<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\EnquiryDemoClass;
use App\Models\StudentDetail;
use App\Models\TuitionInvoice;
use App\Models\TuitionPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Msg91WhatsAppService
{
    protected string $apiUrl = 'https://api.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/bulk/';
    protected ?string $authKey;
    protected ?string $integratedNumber;
    protected ?string $namespace;
    protected ?string $adminNumber;
    protected ?string $demoTemplateName;

    public function __construct()
    {
        $this->authKey          = config('services.msg91.auth_key');
        $this->integratedNumber = config('services.msg91.integrated_number');
        $this->namespace        = config('services.msg91.whatsapp_namespace');
        $this->adminNumber      = config('services.msg91.admin_number');
        $this->demoTemplateName = config('services.msg91.demo_template_name', '30_minute_free_demo_class_student');
    }

    /**
     * Send both student thank you message and admin enquiry alert.
     *
     * @param Enquiry $enquiry
     * @return array
     */
    public function sendEnquiryNotifications(Enquiry $enquiry): array
    {
        $results = [
            'student' => $this->sendStudentEnquiryThankyou($enquiry),
            'admin'   => $this->sendAdminEnquiryNotification($enquiry),
        ];

        return $results;
    }

    /**
     * Send 'student_enquiry_thankyou' template to the student/parent WhatsApp number.
     *
     * @param Enquiry $enquiry
     * @return array
     */
    public function sendStudentEnquiryThankyou(Enquiry $enquiry): array
    {
        $phone = $this->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send student thankyou, phone number is missing.', [
                'enquiry_id' => $enquiry->id,
            ]);
            return ['success' => false, 'error' => 'Phone number missing'];
        }

        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'student_enquiry_thankyou',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace,
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->student_name ?: 'Student'),
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('student_enquiry_thankyou', $payload);
    }

    /**
     * Send 'admission_link_students' template to student WhatsApp number.
     *
     * @param Enquiry $enquiry
     * @param string|null $customLink
     * @return array
     */
    public function sendStudentAdmissionLink(Enquiry $enquiry, ?string $customLink = null): array
    {
        $phone = $this->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send student admission link, phone number is missing.', [
                'enquiry_id' => $enquiry->id,
            ]);
            return ['success' => false, 'error' => 'Phone number missing or invalid.'];
        }

        $baseUrl = config('services.msg91.link_base_url');
        if (!empty($baseUrl) && !str_contains($baseUrl, 'localhost') && !str_contains($baseUrl, '127.0.0.1')) {
            $appFormUrl = $customLink ?: (rtrim($baseUrl, '/') . '/application?token=' . $enquiry->token);
        } else {
            $appFormUrl = $customLink ?: route('application', ['token' => $enquiry->token]);
        }
        $studentName = $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student');

        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'admission_link_students',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace,
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) $studentName,
                                ],
                                'body_2' => [
                                    'type'  => 'text',
                                    'value' => (string) $appFormUrl,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('admission_link_students', $payload);
    }

    /**
     * Send 'demo_time_picker_link_for_student' template to student WhatsApp number.
     *
     * @param Enquiry $enquiry
     * @param string|null $customLink
     * @return array
     */
    public function sendStudentDemoTimePickerLink(Enquiry $enquiry, ?string $customLink = null): array
    {
        $phone = $this->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send student demo time picker link, phone number is missing.', [
                'enquiry_id' => $enquiry->id,
            ]);
            return ['success' => false, 'error' => 'Student WhatsApp number is missing or invalid.'];
        }

        $baseUrl = config('services.msg91.link_base_url');
        if (!empty($baseUrl) && !str_contains($baseUrl, 'localhost') && !str_contains($baseUrl, '127.0.0.1')) {
            $demoUrl = $customLink ?: (rtrim($baseUrl, '/') . '/demo/timeselection/' . $enquiry->token);
        } else {
            $demoUrl = $customLink ?: route('demo.time_selection', ['token' => $enquiry->token]);
        }
        $studentName = $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student');

        $payload = [
            'integrated_number' => $this->integratedNumber ?: '919946212346',
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'demo_time_picker_link_for_student',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace ?: '12fc6f6b_d1b3_47fe_8d17_5df991485d78',
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) $studentName,
                                ],
                                'body_2' => [
                                    'type'  => 'text',
                                    'value' => (string) $demoUrl,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('demo_time_picker_link_for_student', $payload);
    }

    /**
     * Send 'demo_time_confirmation_for_student' template to student WhatsApp number
     * when a demo class time is scheduled (by admin or by student self-booking).
     *
     * Template placeholders:
     * - body_1: Student Name (Hello *{{1}}*,\nThanks for opting for the Demo Tuition Classes...)
     * - body_2: Scheduled Date (Scheduled Date: *{{2}}*)
     * - body_3: Scheduled Time (Scheduled Time: *{{3}}*)
     * - body_4: Subject (Subject: *{{4}}*)
     *
     * @param Enquiry $enquiry
     * @param EnquiryDemoClass $demoClass
     * @return array
     */
    public function sendDemoTimeConfirmationStudent(Enquiry $enquiry, EnquiryDemoClass $demoClass): array
    {
        $phone = $this->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send demo time confirmation, phone number is missing.', [
                'enquiry_id' => $enquiry->id,
                'demo_id'    => $demoClass->id,
            ]);
            return ['success' => false, 'error' => 'Student WhatsApp number is missing or invalid.'];
        }

        $studentName = $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student');

        // Formatted date (e.g. 17 Nov 2026)
        $demoDateStr = $demoClass->demo_date
            ? Carbon::parse($demoClass->demo_date)->format('d M Y')
            : 'N/A';

        // Time slot (e.g. 08:00 - 08:30)
        $timeSlotStr = $demoClass->time_slot ?: 'N/A';

        // Subject (e.g. English)
        $subjectStr = $demoClass->subject ?: 'General Tuition';

        $payload = [
            'integrated_number' => $this->integratedNumber ?: '919946212346',
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'demo_time_confirmation_for_student',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace ?: '12fc6f6b_d1b3_47fe_8d17_5df991485d78',
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) $studentName,
                                ],
                                'body_2' => [
                                    'type'  => 'text',
                                    'value' => (string) $demoDateStr,
                                ],
                                'body_3' => [
                                    'type'  => 'text',
                                    'value' => (string) $timeSlotStr,
                                ],
                                'body_4' => [
                                    'type'  => 'text',
                                    'value' => (string) $subjectStr,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('demo_time_confirmation_for_student', $payload);
    }

    /**
     * Send 'demo_cancellation_for_student_and_faculty' template to the student.
     *
     * @param EnquiryDemoClass $demoClass
     * @return array
     */
    public function sendDemoCancellationToStudent(EnquiryDemoClass $demoClass): array
    {
        $demoClass->loadMissing('enquiry');
        $enquiry = $demoClass->enquiry;

        if (!$enquiry || empty($enquiry->whatsapp_number)) {
            Log::warning('MSG91 WhatsApp: Cannot send demo cancellation to student, phone number is missing.', [
                'demo_id'    => $demoClass->id,
                'enquiry_id' => $demoClass->enquiry_id,
            ]);
            return ['success' => false, 'error' => 'Student WhatsApp number is missing.'];
        }

        $phone = $this->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);
        if (empty($phone)) {
            return ['success' => false, 'error' => 'Student WhatsApp number is invalid.'];
        }

        $studentName = $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student');
        $demoDateStr = $demoClass->demo_date
            ? Carbon::parse($demoClass->demo_date)->format('d M Y')
            : 'N/A';
        $timeSlotStr = $demoClass->time_slot ?: 'N/A';
        $subjectStr  = $demoClass->subject ?: 'General Tuition';

        $payload = [
            'integrated_number' => $this->integratedNumber ?: '919946212346',
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'demo_cancellation_for_student_and_faculty',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace ?: '12fc6f6b_d1b3_47fe_8d17_5df991485d78',
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) $studentName,
                                ],
                                'body_2' => [
                                    'type'  => 'text',
                                    'value' => (string) $demoDateStr,
                                ],
                                'body_3' => [
                                    'type'  => 'text',
                                    'value' => (string) $timeSlotStr,
                                ],
                                'body_4' => [
                                    'type'  => 'text',
                                    'value' => (string) $subjectStr,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('demo_cancellation_for_student_and_faculty', $payload);
    }

    /**
     * Send 'demo_cancellation_for_student_and_faculty' template to the assigned faculty/staff.
     *
     * @param EnquiryDemoClass $demoClass
     * @return array
     */
    public function sendDemoCancellationToFaculty(EnquiryDemoClass $demoClass): array
    {
        $demoClass->loadMissing('faculty.user');
        $faculty = $demoClass->faculty;

        if (!$faculty) {
            Log::warning('MSG91 WhatsApp: Cannot send demo cancellation to faculty, no assigned faculty found.', [
                'demo_id' => $demoClass->id,
            ]);
            return ['success' => false, 'error' => 'No assigned faculty found.'];
        }

        $rawPhone = $faculty->user?->phone ?? ($faculty->phone ?? '');
        $country = $faculty->country ?? 'India';
        $phone = $this->formatPhoneNumber($rawPhone, $country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send demo cancellation to faculty, phone number is missing.', [
                'faculty_id' => $faculty->id,
                'demo_id'    => $demoClass->id,
            ]);
            return ['success' => false, 'error' => 'Faculty WhatsApp number is missing or invalid.'];
        }

        $facultyName = $faculty->user?->name ?? 'Faculty';
        $demoDateStr = $demoClass->demo_date
            ? Carbon::parse($demoClass->demo_date)->format('d M Y')
            : 'N/A';
        $timeSlotStr = $demoClass->time_slot ?: 'N/A';
        $subjectStr  = $demoClass->subject ?: 'General Tuition';

        $payload = [
            'integrated_number' => $this->integratedNumber ?: '919946212346',
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'demo_cancellation_for_student_and_faculty',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace ?: '12fc6f6b_d1b3_47fe_8d17_5df991485d78',
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) $facultyName,
                                ],
                                'body_2' => [
                                    'type'  => 'text',
                                    'value' => (string) $demoDateStr,
                                ],
                                'body_3' => [
                                    'type'  => 'text',
                                    'value' => (string) $timeSlotStr,
                                ],
                                'body_4' => [
                                    'type'  => 'text',
                                    'value' => (string) $subjectStr,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('demo_cancellation_for_student_and_faculty', $payload);
    }

    /**
     * Send 'demo_cancellation_for_student_and_faculty' template to both student and faculty.
     *
     * @param EnquiryDemoClass $demoClass
     * @return array
     */
    public function sendDemoCancellationToBoth(EnquiryDemoClass $demoClass): array
    {
        $results = [
            'student' => $this->sendDemoCancellationToStudent($demoClass),
            'faculty' => $this->sendDemoCancellationToFaculty($demoClass),
        ];

        Log::info("MSG91 WhatsApp: Demo cancellation notifications dispatched for Demo #{$demoClass->id}", [
            'student_success' => !empty($results['student']['success']),
            'faculty_success' => !empty($results['faculty']['success']),
        ]);

        return $results;
    }

    /**
     * Send 'admission_link_reminder_students' template to student WhatsApp number.
     *
     * @param Enquiry $enquiry
     * @param string|null $customLink
     * @return array
     */
    public function sendStudentAdmissionReminder(Enquiry $enquiry, ?string $customLink = null): array
    {
        $phone = $this->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send student admission reminder, phone number is missing.', [
                'enquiry_id' => $enquiry->id,
            ]);
            return ['success' => false, 'error' => 'Phone number missing or invalid.'];
        }

        $baseUrl = config('services.msg91.link_base_url');
        if (!empty($baseUrl) && !str_contains($baseUrl, 'localhost') && !str_contains($baseUrl, '127.0.0.1')) {
            $appFormUrl = $customLink ?: (rtrim($baseUrl, '/') . '/application?token=' . $enquiry->token);
        } else {
            $appFormUrl = $customLink ?: route('application', ['token' => $enquiry->token]);
        }
        $studentName = $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student');

        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'admission_link_reminder_students',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace,
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) $studentName,
                                ],
                                'body_2' => [
                                    'type'  => 'text',
                                    'value' => (string) $appFormUrl,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('admission_link_reminder_students', $payload);
    }

    /**
     * Send '30_minute_free_demo_class_student' template to student WhatsApp number.
     *
     * @param Enquiry $enquiry
     * @param EnquiryDemoClass $demoClass
     * @return array
     */
    public function sendDemoMeetingLink(Enquiry $enquiry, EnquiryDemoClass $demoClass): array
    {
        $phone = $this->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send demo meeting link, phone number is missing.', [
                'enquiry_id' => $enquiry->id,
                'demo_id'    => $demoClass->id,
            ]);
            return ['success' => false, 'error' => 'Student WhatsApp number is missing or invalid.'];
        }

        $templateName = $this->demoTemplateName ?: '30_minute_free_demo_class_student';

        // Student greeting name
        $studentName = $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student');

        // Demo Date (e.g. 24 Oct 2026)
        $demoDateStr = $demoClass->demo_date
            ? Carbon::parse($demoClass->demo_date)->format('d M Y')
            : 'N/A';

        // Time slot (e.g. 10:00 AM - 10:30 AM)
        $timeSlotStr = $demoClass->time_slot ?: 'N/A';

        // Subject (e.g. Mathematics)
        $subjectStr = $demoClass->subject ?: 'General Tuition';

        // Class / Grade (e.g. Grade 10)
        $gradeStr = $demoClass->grade ?: ($enquiry->grade ?: '-');

        // Google Meet Link
        $meetLinkStr = $demoClass->meet_link ?: 'https://meet.google.com';

        if ($templateName === '30_minute_free_demo_class_student') {
            // Template: 30_minute_free_demo_class_student
            // {{1}} = Hello {{1}} , (Student name)
            // {{2}} = Date: {{2}}
            // {{3}} = Time: {{3}}
            // Duration: 30 Minutes (fixed in template)
            // {{4}} = Subject: {{4}}
            // {{5}} = Class/Grade: {{5}}
            // {{6}} = Join the Demo Class: {{6}}
            $components = [
                'body_1' => [
                    'type'  => 'text',
                    'value' => (string) $studentName,
                ],
                'body_2' => [
                    'type'  => 'text',
                    'value' => (string) $demoDateStr,
                ],
                'body_3' => [
                    'type'  => 'text',
                    'value' => (string) $timeSlotStr,
                ],
                'body_4' => [
                    'type'  => 'text',
                    'value' => (string) $subjectStr,
                ],
                'body_5' => [
                    'type'  => 'text',
                    'value' => (string) $gradeStr,
                ],
                'body_6' => [
                    'type'  => 'text',
                    'value' => (string) $meetLinkStr,
                ],
            ];
        } else {
            // Legacy / Fallback 8-parameter format
            $recipientName = $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student');
            $durationMinutes = $demoClass->duration_minutes ?: 30;
            $durationStr = "{$durationMinutes} mins";

            $components = [
                'body_1' => [
                    'type'  => 'text',
                    'value' => (string) $recipientName,
                ],
                'body_2' => [
                    'type'  => 'text',
                    'value' => (string) $studentName,
                ],
                'body_3' => [
                    'type'  => 'text',
                    'value' => (string) $demoDateStr,
                ],
                'body_4' => [
                    'type'  => 'text',
                    'value' => (string) $timeSlotStr,
                ],
                'body_5' => [
                    'type'  => 'text',
                    'value' => (string) $durationStr,
                ],
                'body_6' => [
                    'type'  => 'text',
                    'value' => (string) $subjectStr,
                ],
                'body_7' => [
                    'type'  => 'text',
                    'value' => (string) $gradeStr,
                ],
                'body_8' => [
                    'type'  => 'text',
                    'value' => (string) $meetLinkStr,
                ],
            ];
        }

        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => $templateName,
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace,
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => $components,
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage($templateName, $payload);
    }

    /**
     * Send '30_minute_free_demo_class_student' template for approved demo class.
     * Alias for sendDemoMeetingLink.
     *
     * @param Enquiry $enquiry
     * @param EnquiryDemoClass $demoClass
     * @return array
     */
    public function send30MinDemoClassStudent(Enquiry $enquiry, EnquiryDemoClass $demoClass): array
    {
        return $this->sendDemoMeetingLink($enquiry, $demoClass);
    }

    /**
     * Send 'new_enquiry_admin' template to admin WhatsApp number(s).
     *
     * @param Enquiry $enquiry
     * @return array
     */
    public function sendAdminEnquiryNotification(Enquiry $enquiry): array
    {
        // Support comma-separated admin numbers in config
        $rawAdminNumbers = explode(',', $this->adminNumber ?? '');
        $adminPhones = [];

        foreach ($rawAdminNumbers as $rawPhone) {
            $formatted = $this->formatPhoneNumber(trim($rawPhone));
            if (!empty($formatted)) {
                $adminPhones[] = $formatted;
            }
        }

        if (empty($adminPhones)) {
            Log::warning('MSG91 WhatsApp: No valid admin phone number configured in services.msg91.admin_number.');
            return ['success' => false, 'error' => 'No admin phone configured'];
        }

        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => 'new_enquiry_admin',
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace,
                    'to_and_components' => [
                        [
                            'to'         => $adminPhones,
                            'components' => [
                                'body_1' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->student_name ?? '-'),
                                ],
                                'body_2' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->curriculum ?? '-'),
                                ],
                                'body_3' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->grade ?? '-'),
                                ],
                                'body_4' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->subjects_needed ?? '-'),
                                ],
                                'body_5' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->parent_name ?? '-'),
                                ],
                                'body_6' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->whatsapp_number ?? '-'),
                                ],
                                'body_7' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->country ?? '-'),
                                ],
                                'body_8' => [
                                    'type'  => 'text',
                                    'value' => (string) ($enquiry->timezone ?? '-'),
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage('new_enquiry_admin', $payload);
    }

    /**
     * Send 'tuition_meeting_reminder_faculty_3_hours_prior' template to faculty.
     */
    public function sendFaculty3HourReminder($faculty, $session): array
    {
        $rawPhone = $faculty->user?->phone ?? ($faculty->phone ?? '');
        $country = $faculty->country ?? 'India';
        $phone = $this->formatPhoneNumber($rawPhone, $country);

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send faculty 3-hour reminder, phone number missing.', [
                'faculty_id' => $faculty->id,
                'session_id' => $session->id ?? null,
            ]);
            return ['success' => false, 'error' => 'Faculty phone number missing.'];
        }

        $facultyName = $faculty->user?->name ?? 'Faculty';
        $subject = $session->subject ?? ($session->title ?? '-');
        $dateStr = $session->session_date ? Carbon::parse($session->session_date)->format('d M Y') : date('d M Y');
        $timeSlot = $session->time_slot ?? 'Scheduled Time';
        $grade = $session->grade ?: ($session->curriculum ?: '-');
        $meetLink = $session->meet_link ?: 'https://meet.google.com';

        // Resolve student name / batch display for placeholder {{2}}
        $recipients = $session->getRecipients();
        if ($session->class_type === 'one_to_one') {
            $studentDisplay = $session->tuitionSubject?->studentDetail?->student_name ?? ($recipients[0]['name'] ?? 'Student');
        } elseif ($session->class_type === 'demo_class') {
            $studentDisplay = $session->demoClass?->enquiry?->student_name ?: ($session->demoClass?->enquiry?->parent_name ?: 'Demo Student');
        } else {
            $batchName = $session->batch?->batch_name ?? 'Batch';
            $studentNames = !empty($recipients) ? implode(', ', array_slice(array_column($recipients, 'name'), 0, 3)) : '';
            $studentDisplay = !empty($studentNames) ? "{$batchName} ({$studentNames})" : $batchName;
        }

        // Template placeholders for tuition_meeting_reminder_faculty_3_hours_prior:
        // 1: Faculty Name (Hello {{1}} ,)
        // 2: Student (Student: {{2}})
        // 3: Date (Date: {{3}})
        // 4: Time (Time: {{4}})
        // 5: Subject (Subject: {{5}})
        // 6: Class/Grade (Class/Grade: {{6}})
        // 7: Google Meet Link (🔗 Google Meet Link: {{7}})
        return $this->sendTemplateMessage('tuition_meeting_reminder_faculty_3_hours_prior', $phone, [
            $facultyName,
            $studentDisplay,
            $dateStr,
            $timeSlot,
            $subject,
            $grade,
            $meetLink,
        ]);
    }

    /**
     * Send 'tuition_meeting_reminder_student_3_hours_prior' template to student.
     */
    public function sendStudent3HourReminder(string $studentPhone, string $studentName, $session, ?string $country = null): array
    {
        $phone = $this->formatPhoneNumber($studentPhone, $country);

        if (empty($phone)) {
            return ['success' => false, 'error' => 'Student phone number missing.'];
        }

        $subject = $session->subject ?? ($session->title ?? 'Tuition Class');
        $dateStr = $session->session_date ? Carbon::parse($session->session_date)->format('d M Y') : date('d M Y');
        $timeSlot = $session->time_slot ?? 'Scheduled Time';
        $grade = $session->grade ?: ($session->curriculum ?: '-');
        $meetLink = $session->meet_link ?: 'https://meet.google.com';

        // Calculate session duration
        $durationStr = '60 mins';
        if ($session->class_type === 'demo_class' && $session->demoClass) {
            $mins = $session->demoClass->duration_minutes ?: 30;
            $durationStr = "{$mins} mins";
        } elseif (!empty($session->start_time) && !empty($session->end_time)) {
            try {
                $start = Carbon::parse($session->start_time);
                $end = Carbon::parse($session->end_time);
                $diff = $start->diffInMinutes($end);
                if ($diff > 0) {
                    $durationStr = "{$diff} mins";
                }
            } catch (\Throwable $e) {}
        }

        // Template placeholders for tuition_meeting_reminder_student_3_hours_prior:
        // 1: Student Name (Hello {{1}} ,)
        // 2: Date (Date: {{2}})
        // 3: Time (Time: {{3}})
        // 4: Duration (Duration: {{4}})
        // 5: Subject (Subject: {{5}})
        // 6: Class/Grade (Class/Grade: {{6}})
        // 7: Join Meet Link (🔗 Join the Tuition Class: {{7}})
        return $this->sendTemplateMessage('tuition_meeting_reminder_student_3_hours_prior', $phone, [
            $studentName,
            $dateStr,
            $timeSlot,
            $durationStr,
            $subject,
            $grade,
            $meetLink,
        ]);
    }

    /**
     * Send 'faculty_unavailable_session_update' template to student/admin.
     */
    public function sendFacultyUnavailableUpdate(string $targetPhone, string $recipientName, $session, ?string $reason = null, ?string $country = null): array
    {
        $phone = $this->formatPhoneNumber($targetPhone, $country);

        if (empty($phone)) {
            return ['success' => false, 'error' => 'Recipient phone number missing.'];
        }

        $subject = $session->subject ?? ($session->title ?? 'Tuition Class');
        $dateStr = $session->session_date ? Carbon::parse($session->session_date)->format('d M Y') : date('d M Y');
        $timeSlot = $session->time_slot ?? 'Scheduled Time';

        // Template placeholders for faculty_unavailable_session_update:
        // 1: Recipient Name (Hello {{1}} ,)
        // 2: Scheduled Date (🗓 Scheduled Date: {{2}})
        // 3: Scheduled Time (⏰ Scheduled Time: {{3}})
        // 4: Subject (📖 Subject: {{4}})
        return $this->sendTemplateMessage('faculty_unavailable_session_update', $phone, [
            $recipientName,
            $dateStr,
            $timeSlot,
            $subject,
        ]);
    }

    /**
     * Send 'student_unavailable_session_update' template to faculty.
     *
     * Template placeholders:
     * 1: Faculty Name (Hello *{{1}}* ,)
     * 2: Scheduled Date (Scheduled Date: *{{2}}*)
     * 3: Scheduled Time (Scheduled Time: *{{3}}*)
     * 4: Subject (Subject: *{{4}}*)
     *
     * @param \App\Models\Faculty|string|null $faculty
     * @param \App\Models\DailyClassSession $session
     * @return array
     */
    public function sendStudentUnavailableUpdateToFaculty($faculty, $session): array
    {
        if (is_string($faculty)) {
            $phone = $this->formatPhoneNumber($faculty);
            $facultyName = 'Faculty';
        } else {
            if (!$faculty && $session) {
                $session->loadMissing(['faculty.user', 'tuitionSubject.faculty.user', 'batch.faculty.user']);
                $faculty = $session->faculty ?: ($session->tuitionSubject?->faculty ?: $session->batch?->faculty);
            }

            if (!$faculty) {
                Log::warning('MSG91 WhatsApp: Cannot send student unavailable update, faculty record missing.', [
                    'session_id' => $session->id ?? null,
                ]);
                return ['success' => false, 'error' => 'Faculty record missing.'];
            }

            $faculty->loadMissing('user');
            $rawPhone = $faculty->phone ?: ($faculty->user?->phone ?? '');
            $country = $faculty->country ?? 'India';
            $phone = $this->formatPhoneNumber($rawPhone, $country);
            $facultyName = $faculty->user?->name ?? 'Faculty';
        }

        if (empty($phone)) {
            Log::warning('MSG91 WhatsApp: Cannot send student unavailable update, faculty phone number missing.', [
                'faculty_id' => is_object($faculty) ? $faculty->id : null,
                'session_id' => $session->id ?? null,
            ]);
            return ['success' => false, 'error' => 'Faculty phone number missing.'];
        }

        $subject = $session->subject ?? ($session->title ?? 'Tuition Class');
        $dateStr = $session->session_date ? Carbon::parse($session->session_date)->format('d M Y') : date('d M Y');
        $timeSlot = $session->time_slot ?? 'Scheduled Time';

        return $this->sendTemplateMessage('student_unavailable_session_update', $phone, [
            $facultyName,
            $dateStr,
            $timeSlot,
            $subject,
        ]);
    }

    /**
     * Send 'meeting_cancelled_automatic_notification' template to student/admin.
     */
    public function sendMeetingCancelledNotification(string $targetPhone, string $recipientName, $session, ?string $reason = null, ?string $country = null): array
    {
        $phone = $this->formatPhoneNumber($targetPhone, $country);

        if (empty($phone)) {
            return ['success' => false, 'error' => 'Recipient phone number missing.'];
        }

        $subject = $session->subject ?? ($session->title ?? 'Tuition Class');
        $dateStr = $session->session_date ? Carbon::parse($session->session_date)->format('d M Y') : date('d M Y');
        $timeSlot = $session->time_slot ?? 'Scheduled Time';
        $grade = $session->grade ?: ($session->curriculum ?: '-');

        // Template placeholders for meeting_cancelled_automatic_notification:
        // 1: Recipient Name (Hello {{1}} ,)
        // 2: Scheduled Date (scheduled for {{2}})
        // 3: Scheduled Time (at {{3}})
        // 4: Subject (Subject: {{4}})
        // 5: Class/Grade (Class/Grade: {{5}})
        return $this->sendTemplateMessage('meeting_cancelled_automatic_notification', $phone, [
            $recipientName,
            $dateStr,
            $timeSlot,
            $subject,
            $grade,
        ]);
    }

    /**
     * Send 'payment_confirmation_student' template via MSG91 WhatsApp.
     *
     * Template variables:
     * body_1: Student Name
     * body_2: Amount Paid (e.g. ₹12,000.00)
     * body_3: Payment Date (e.g. 24 Oct 2026)
     * body_4: Tuition Description (e.g. October 2026 Tuition)
     * body_5: Receipt / Reference No. (e.g. INV-202610-0018 / pay_xxxx)
     */
    public function sendPaymentConfirmation(StudentDetail $student, TuitionInvoice $invoice, ?TuitionPayment $payment = null): array
    {
        $phone = $this->formatPhoneNumber($student->phone_number, $student->country ?? null);

        if (empty($phone)) {
            Log::warning("MSG91 WhatsApp: Cannot send payment confirmation, student phone missing [Student ID: {$student->id}].");
            return ['success' => false, 'error' => 'Student phone number is missing'];
        }

        $paidAmount = $payment ? $payment->amount : $invoice->paid_amount;
        $amountFormatted = '₹' . number_format($paidAmount > 0 ? $paidAmount : $invoice->total_amount, 2);

        $paidDate = $payment && $payment->paid_date
            ? Carbon::parse($payment->paid_date)->format('d M Y')
            : ($invoice->paid_at ? Carbon::parse($invoice->paid_at)->format('d M Y') : date('d M Y'));

        // Derive subject / tuition summary
        $courses = $invoice->items->pluck('course_name')->filter()->unique()->values()->all();
        $tuitionDesc = !empty($courses)
            ? ($invoice->billing_month . ' Tuition (' . implode(', ', $courses) . ')')
            : ($invoice->billing_month . ' Tuition Fee');

        // Reference number
        $refNo = $payment?->transaction_id ?: ($invoice->razorpay_payment_id ?: $invoice->invoice_number);

        return $this->sendTemplateMessage('payment_confirmation_student', $phone, [
            $student->student_name ?: 'Student',
            $amountFormatted,
            $paidDate,
            $tuitionDesc,
            $refNo,
        ]);
    }

    /**
     * Resolve the public invoice link respecting configured link_base_url.
     */
    protected function resolveInvoicePublicLink(TuitionInvoice $invoice): string
    {
        $baseUrl = config('services.msg91.link_base_url');
        $token = $invoice->secure_token ?: ($invoice->public_url ? basename($invoice->public_url) : $invoice->invoice_number);
        if (!empty($baseUrl) && !str_contains($baseUrl, 'localhost') && !str_contains($baseUrl, '127.0.0.1')) {
            return rtrim($baseUrl, '/') . '/invoice/' . $token;
        }

        return $invoice->public_url;
    }

    /**
     * Build transparent tuition description including previous month extra hours if present.
     */
    protected function buildInvoiceDescription(TuitionInvoice $invoice): string
    {
        $invoice->loadMissing('items');
        $regularCourses = $invoice->items->where('item_type', '!=', 'extra_hour')
            ->pluck('course_name')->filter()->unique()->values()->all();
        $extraMonths = $invoice->items->where('item_type', 'extra_hour')
            ->pluck('reference_month')->filter()->unique()->values()->all();

        $desc = !empty($regularCourses)
            ? ($invoice->billing_month . ' Tuition (' . implode(', ', $regularCourses) . ')')
            : ($invoice->billing_month . ' Tuition');

        if (!empty($extraMonths)) {
            $desc .= ' + ' . implode(', ', $extraMonths) . ' Extra Hours';
        }

        return $desc;
    }

    /**
     * Send 'monthly_payment_reminder_first_reminder' template via MSG91 WhatsApp.
     * Sent on the last day of the previous month.
     *
     * Template variables:
     * body_1: Student Name
     * body_2: Amount Due (e.g. ₹12,000.00)
     * body_3: Due Date (e.g. 01 Feb 2027)
     * body_4: Tuition Description (e.g. February 2027 Tuition + January 2027 Extra Hours)
     * body_5: Masked Invoice Link
     */
    public function sendMonthlyFirstReminder(StudentDetail $student, TuitionInvoice $invoice): array
    {
        $phone = $this->formatPhoneNumber($student->phone_number, $student->country ?? null);

        if (empty($phone)) {
            Log::warning("MSG91 WhatsApp: Cannot send 1st payment reminder, student phone missing [Student ID: {$student->id}].");
            return ['success' => false, 'error' => 'Student phone number is missing'];
        }

        if (empty($invoice->payment_url)) {
            Log::warning("MSG91 WhatsApp: Cannot send 1st payment reminder, Razorpay payment URL is empty [Invoice ID: {$invoice->id}].");
            return ['success' => false, 'error' => 'Razorpay payment URL is not generated yet'];
        }

        $dueAmount = $invoice->balance_amount > 0 ? $invoice->balance_amount : $invoice->total_amount;
        $amountFormatted = '₹' . number_format($dueAmount, 2);
        $dueDate = $invoice->due_date
            ? Carbon::parse($invoice->due_date)->format('d M Y')
            : Carbon::createFromFormat('F Y', $invoice->billing_month)->startOfMonth()->format('d M Y');

        $tuitionDesc = $this->buildInvoiceDescription($invoice);
        $invoiceLink = $this->resolveInvoicePublicLink($invoice);

        return $this->sendTemplateMessage('monthly_payment_reminder_first_reminder', $phone, [
            $student->student_name ?: 'Student',
            $amountFormatted,
            $dueDate,
            $tuitionDesc,
            $invoiceLink,
        ]);
    }

    /**
     * Send 'monthly_payment_reminder_second_reminder' template via MSG91 WhatsApp.
     * Sent on 5th of the month.
     *
     * Template variables:
     * body_1: Student Name
     * body_2: Pending Amount (e.g. ₹12,000.00)
     * body_3: Due Date (e.g. 01 Feb 2027)
     * body_4: Masked Invoice Link
     */
    public function sendMonthlySecondReminder(StudentDetail $student, TuitionInvoice $invoice): array
    {
        return $this->sendSubsequentMonthlyReminder($student, $invoice, 'monthly_payment_reminder_second_reminder', '2nd');
    }

    /**
     * Send final monthly payment reminder via MSG91 WhatsApp.
     * Sent on 7th of the month.
     */
    public function sendMonthlyFinalReminder(StudentDetail $student, TuitionInvoice $invoice): array
    {
        $templateName = (string) config('services.msg91.final_reminder_template', 'monthly_payment_reminder_second_reminder');
        return $this->sendSubsequentMonthlyReminder($student, $invoice, $templateName ?: 'monthly_payment_reminder_second_reminder', 'final');
    }

    /**
     * Shared dispatcher for 2nd & final monthly payment reminder templates.
     */
    protected function sendSubsequentMonthlyReminder(
        StudentDetail $student,
        TuitionInvoice $invoice,
        string $templateName,
        string $label
    ): array {
        $phone = $this->formatPhoneNumber($student->phone_number, $student->country ?? null);

        if (empty($phone)) {
            Log::warning("MSG91 WhatsApp: Cannot send {$label} payment reminder, student phone missing [Student ID: {$student->id}].");
            return ['success' => false, 'error' => 'Student phone number is missing'];
        }

        if (empty($invoice->payment_url)) {
            Log::warning("MSG91 WhatsApp: Cannot send {$label} payment reminder, Razorpay payment URL is empty [Invoice ID: {$invoice->id}].");
            return ['success' => false, 'error' => 'Razorpay payment URL is not generated yet'];
        }

        $dueAmount = $invoice->balance_amount > 0 ? $invoice->balance_amount : $invoice->total_amount;
        $amountFormatted = '₹' . number_format($dueAmount, 2);
        $dueDate = $invoice->due_date
            ? Carbon::parse($invoice->due_date)->format('d M Y')
            : Carbon::createFromFormat('F Y', $invoice->billing_month)->startOfMonth()->format('d M Y');

        $invoiceLink = $this->resolveInvoicePublicLink($invoice);

        return $this->sendTemplateMessage($templateName, $phone, [
            $student->student_name ?: 'Student',
            $amountFormatted,
            $dueDate,
            $invoiceLink,
        ]);
    }

    /**
     * Generic sender for MSG91 WhatsApp template with numeric body parameters.
     */
    public function sendTemplateMessage(string $templateName, string $phone, array $variables): array
    {
        $components = [];
        $i = 1;
        foreach ($variables as $val) {
            $components["body_{$i}"] = [
                'type'  => 'text',
                'value' => (string) ($val ?? ''),
            ];
            $i++;
        }

        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type'      => 'template',
            'payload'           => [
                'messaging_product' => 'whatsapp',
                'type'              => 'template',
                'template'          => [
                    'name'              => $templateName,
                    'language'          => [
                        'code'   => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace'         => $this->namespace,
                    'to_and_components' => [
                        [
                            'to'         => [$phone],
                            'components' => $components,
                        ],
                    ],
                ],
            ],
        ];

        return $this->dispatchMessage($templateName, $payload);
    }

    /**
     * Dispatch HTTP request to MSG91 WhatsApp Outbound Bulk endpoint.
     *
     * @param string $templateName
     * @param array $payload
     * @return array
     */
    protected function dispatchMessage(string $templateName, array $payload): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'authkey'      => $this->authKey,
            ])
            ->timeout(15)
            ->post($this->apiUrl, $payload);

            $body = $response->json();

            // In MSG91 bulk outbound, errors are returned inside the json response even with 200/400
            $isError = isset($body['hasError']) && ($body['hasError'] === true || $body['hasError'] === 'true');
            $errorMsg = $body['errors'] ?? $response->body();

            if ($isError || !$response->successful()) {
                Log::error("MSG91 WhatsApp error response [{$templateName}]: " . json_encode($errorMsg), [
                    'payload'  => $payload,
                    'response' => $body ?? $response->body(),
                ]);
                return ['success' => false, 'error' => $errorMsg];
            }

            Log::info("MSG91 WhatsApp message sent successfully [{$templateName}].", [
                'response' => $body ?? $response->body(),
            ]);

            return ['success' => true, 'response' => $body];
        } catch (\Throwable $e) {
            Log::error("MSG91 WhatsApp exception [{$templateName}]: " . $e->getMessage(), [
                'exception' => $e,
            ]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Normalize and format phone number with international country code.
     *
     * @param string|null $number
     * @param string|null $country
     * @return string
     */
    public function formatPhoneNumber(?string $number, ?string $country = null): string
    {
        if (empty($number)) {
            return '';
        }

        // Keep only digits
        $clean = preg_replace('/[^0-9]/', '', $number);

        if (empty($clean)) {
            return '';
        }

        // Strip international dialing double-zero (00...) prefix e.g. 00971 -> 971
        $clean = preg_replace('/^00+/', '', $clean);

        $countryName = strtolower(trim($country ?? ''));

        // Check if clean number already starts with known international prefixes
        if (str_starts_with($clean, '91') && strlen($clean) === 12) {
            return $clean;
        }
        if (str_starts_with($clean, '971') && (strlen($clean) === 11 || strlen($clean) === 12)) {
            return $clean;
        }
        if (str_starts_with($clean, '966') && (strlen($clean) === 11 || strlen($clean) === 12)) {
            return $clean;
        }
        if (str_starts_with($clean, '960') && (strlen($clean) === 10 || strlen($clean) === 11)) {
            return $clean;
        }
        if (str_starts_with($clean, '974') && strlen($clean) === 11) {
            return $clean;
        }
        if (str_starts_with($clean, '968') && strlen($clean) === 11) {
            return $clean;
        }
        if (str_starts_with($clean, '965') && strlen($clean) === 11) {
            return $clean;
        }
        if (str_starts_with($clean, '973') && strlen($clean) === 11) {
            return $clean;
        }

        // Handle auto-prefixing country codes if user typed local format without international code
        if ($countryName === 'india' || empty($countryName)) {
            if (str_starts_with($clean, '0') && strlen($clean) === 11) {
                $clean = substr($clean, 1);
            }
            if (strlen($clean) === 10 && preg_match('/^[6-9]/', $clean)) {
                $clean = '91' . $clean;
            }
        } elseif ($countryName === 'uae' || str_contains($countryName, 'emirates')) {
            $clean = ltrim($clean, '0');
            if (strlen($clean) === 9) {
                $clean = '971' . $clean;
            }
        } elseif (str_contains($countryName, 'saudi')) {
            $clean = ltrim($clean, '0');
            if (strlen($clean) === 9) {
                $clean = '966' . $clean;
            }
        } elseif ($countryName === 'maldives') {
            $clean = ltrim($clean, '0');
            if (strlen($clean) === 7) {
                $clean = '960' . $clean;
            }
        } elseif ($countryName === 'qatar') {
            $clean = ltrim($clean, '0');
            if (strlen($clean) === 8) {
                $clean = '974' . $clean;
            }
        } elseif ($countryName === 'oman') {
            $clean = ltrim($clean, '0');
            if (strlen($clean) === 8) {
                $clean = '968' . $clean;
            }
        } elseif ($countryName === 'kuwait') {
            $clean = ltrim($clean, '0');
            if (strlen($clean) === 8) {
                $clean = '965' . $clean;
            }
        } elseif ($countryName === 'bahrain') {
            $clean = ltrim($clean, '0');
            if (strlen($clean) === 8) {
                $clean = '973' . $clean;
            }
        }

        return $clean;
    }
}
