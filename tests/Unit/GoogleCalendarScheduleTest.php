<?php

namespace Tests\Unit;

use App\Models\Batch;
use App\Models\Enquiry;
use App\Models\Faculty;
use App\Models\GoogleAccount;
use App\Models\GoogleMeetLink;
use App\Models\TuitionSubject;
use App\Services\GoogleCalendarService;
use App\Services\GoogleMeetService;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class GoogleCalendarScheduleTest extends TestCase
{
    public function test_weekly_specs_for_monday_and_tuesday_10_to_11_am(): void
    {
        $faculty = new Faculty([
            'timezone' => 'IST (GMT+5:30)',
            'country'  => 'India',
        ]);

        $tuition = new TuitionSubject([
            'subjects' => 'Mathematics',
            'status'   => 'active',
            'schedules' => [
                ['day' => 'Monday', 'time_slot' => '10:00 - 11:00', 'start_time' => '10:00', 'end_time' => '11:00'],
                ['day' => 'Tuesday', 'time_slot' => '10:00 - 11:00', 'start_time' => '10:00', 'end_time' => '11:00'],
            ],
        ]);
        $tuition->setRelation('faculty', $faculty);
        $tuition->setRelation('tuitionSchedules', collect());

        // Friday 2026-12-04 in Asia/Kolkata -> next matching weekday must be Monday 2026-12-07
        $refNow = Carbon::create(2026, 12, 4, 15, 0, 0, 'Asia/Kolkata');
        $validUntil = Carbon::create(2027, 12, 4, 23, 59, 59, 'Asia/Kolkata');

        $specs = GoogleMeetService::buildWeeklyCalendarSpecsForEntity($tuition, 12, $validUntil, $refNow);

        $this->assertCount(1, $specs);
        $this->assertSame(['MO', 'TU'], $specs[0]['bydays']);
        $this->assertSame('Asia/Kolkata', $specs[0]['timezone']);
        $this->assertSame('2026-12-07 10:00', $specs[0]['start']->format('Y-m-d H:i'));
        $this->assertSame('2026-12-07 11:00', $specs[0]['end']->format('Y-m-d H:i'));
        $this->assertStringStartsWith('RRULE:FREQ=WEEKLY;BYDAY=MO,TU;UNTIL=', $specs[0]['recurrence'][0]);
        $this->assertStringNotContainsString('FREQ=DAILY', $specs[0]['recurrence'][0]);
    }

    public function test_weekly_specs_split_days_with_different_time_slots(): void
    {
        $faculty = new Faculty([
            'timezone' => 'Asia/Kolkata',
            'country'  => 'India',
        ]);

        $batch = new Batch([
            'batch_name' => 'IGCSE Math',
            'status'     => 'open',
            'schedules'  => [
                ['day' => 'Monday', 'time_slot' => '10:00 - 11:00', 'start_time' => '10:00', 'end_time' => '11:00'],
                ['day' => 'Wednesday', 'time_slot' => '16:00 - 17:00', 'start_time' => '16:00', 'end_time' => '17:00'],
            ],
        ]);
        $batch->setRelation('faculty', $faculty);
        $batch->setRelation('batchSchedules', collect());

        $refNow = Carbon::create(2026, 12, 4, 9, 0, 0, 'Asia/Kolkata');
        $specs = GoogleMeetService::buildWeeklyCalendarSpecsForEntity($batch, 12, null, $refNow);

        $this->assertCount(2, $specs);
        $this->assertSame(['MO'], $specs[0]['bydays']);
        $this->assertSame('2026-12-07 10:00', $specs[0]['start']->format('Y-m-d H:i'));
        $this->assertSame(['WE'], $specs[1]['bydays']);
        $this->assertSame('2026-12-09 16:00', $specs[1]['start']->format('Y-m-d H:i'));
    }

    public function test_weekly_specs_returns_empty_when_no_schedule_or_batch_ended(): void
    {
        $batchNoSchedule = new Batch(['status' => 'open', 'schedules' => []]);
        $batchNoSchedule->setRelation('batchSchedules', collect());
        $this->assertSame([], GoogleMeetService::buildWeeklyCalendarSpecsForEntity($batchNoSchedule));

        $endedBatch = new Batch([
            'status'    => 'open',
            'end_date'  => '2026-11-01',
            'schedules' => [
                ['day' => 'Monday', 'time_slot' => '10:00 - 11:00'],
            ],
        ]);
        $endedBatch->setRelation('batchSchedules', collect());
        $refNow = Carbon::create(2026, 12, 4, 9, 0, 0, 'UTC');
        $this->assertSame([], GoogleMeetService::buildWeeklyCalendarSpecsForEntity($endedBatch, 12, null, $refNow));
    }

    public function test_google_calendar_service_sends_exact_start_end_and_no_daily_365_recurrence(): void
    {
        $history = [];
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'id'          => 'evt_weekly_123',
                'hangoutLink' => 'https://meet.google.com/abc-defg-hij',
            ])),
            new Response(200, [], json_encode(['name' => 'spaces/abc-defg-hij'])),
            new Response(200, [], json_encode([
                'id'          => 'evt_demo_456',
                'hangoutLink' => 'https://meet.google.com/xyz-pqrs-tuv',
            ])),
            new Response(200, [], json_encode(['name' => 'spaces/xyz-pqrs-tuv'])),
        ]);

        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));
        $client = new Client(['handler' => $stack]);

        $service = new class($client) extends GoogleCalendarService {
            public function __construct(Client $mockClient)
            {
                $this->http = $mockClient;
            }
        };

        $account = new GoogleAccount([
            'email'        => 'admin@example.com',
            'access_token' => 'ya29.mock_token',
            'expires_at'   => Carbon::now()->addHour(),
        ]);

        // 1. Weekly Monday & Tuesday 10:00-11:00
        $start = Carbon::create(2026, 12, 7, 10, 0, 0, 'Asia/Kolkata');
        $end = Carbon::create(2026, 12, 7, 11, 0, 0, 'Asia/Kolkata');
        $rrule = ['RRULE:FREQ=WEEKLY;BYDAY=MO,TU;UNTIL=20271204T182959Z'];

        $weeklyRes = $service->createGoogleMeetRoom(
            '1-on-1: Irfana (Math)',
            'Radicle Study session',
            'tutor@example.com',
            ['student@example.com'],
            $account,
            $start,
            $end,
            'Asia/Kolkata',
            $rrule
        );

        $this->assertTrue($weeklyRes['success']);
        $weeklyPayload = json_decode((string) $history[0]['request']->getBody(), true);
        $this->assertSame('2026-12-07T10:00:00+05:30', $weeklyPayload['start']['dateTime']);
        $this->assertSame('2026-12-07T11:00:00+05:30', $weeklyPayload['end']['dateTime']);
        $this->assertSame('Asia/Kolkata', $weeklyPayload['start']['timeZone']);
        $this->assertSame($rrule, $weeklyPayload['recurrence']);

        // 2. One-time Demo Class (no recurrence key at all)
        $demoStart = Carbon::create(2026, 12, 8, 15, 30, 0, 'Asia/Kolkata');
        $demoEnd = Carbon::create(2026, 12, 8, 16, 0, 0, 'Asia/Kolkata');

        $demoRes = $service->createGoogleMeetRoom(
            'Demo Class: Irfana (Math)',
            '30-min Demo',
            'tutor@example.com',
            [],
            $account,
            $demoStart,
            $demoEnd,
            'Asia/Kolkata',
            null
        );

        $this->assertTrue($demoRes['success']);
        $demoPayload = json_decode((string) $history[2]['request']->getBody(), true);
        $this->assertSame('2026-12-08T15:30:00+05:30', $demoPayload['start']['dateTime']);
        $this->assertSame('2026-12-08T16:00:00+05:30', $demoPayload['end']['dateTime']);
        $this->assertArrayNotHasKey('recurrence', $demoPayload);
    }

    public function test_google_meet_link_get_all_event_ids_deduplicates(): void
    {
        $link = new GoogleMeetLink([
            'google_event_id'  => 'evt_1',
            'google_event_ids' => ['evt_1', 'evt_2', ''],
        ]);

        $this->assertSame(['evt_1', 'evt_2'], $link->getAllEventIds());
    }
}
