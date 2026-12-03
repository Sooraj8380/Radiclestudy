<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentAuth extends Model
{
    use HasFactory;

    protected $table = 'student_auth';

    protected $fillable = [
        'student_detail_id',
        'user_id',
        'username',
        'password',
        'plain_password',
        'status',
    ];

    protected $hidden = [
        'password',
        'plain_password',
    ];

    /**
     * In-memory only temporary plaintext password for immediate onboarding email dispatch.
     * Never persisted to the database.
     */
    public ?string $temporaryPlainPassword = null;

    /**
     * Get the student detail associated with this authentication record.
     */
    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    /**
     * Get the core user account associated with this authentication record.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Generate a secure, readable random password using a CSPRNG.
     */
    public static function generateRandomPassword(): string
    {
        $letters = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ';
        $maxIdx = strlen($letters) - 1;
        $randomChars = '';
        for ($i = 0; $i < 5; $i++) {
            $randomChars .= $letters[random_int(0, $maxIdx)];
        }
        $randomDigits = random_int(100, 999);
        return 'RS@' . $randomChars . $randomDigits;
    }

    /**
     * Create or retrieve credentials for a given student detail record.
     */
    public static function createCredentialsForStudent(StudentDetail $student): self
    {
        // 1. Check if auth record already exists
        $existing = self::where('student_detail_id', $student->id)->first();
        if ($existing) {
            // Ensure username matches current enrollment_number if changed
            if (!empty($student->enrollment_number) && $existing->username !== $student->enrollment_number) {
                $existing->update(['username' => $student->enrollment_number]);
            }

            // Ensure linked user exists
            if (!$existing->user_id || !$existing->user) {
                $newPass = self::generateRandomPassword();
                $user = self::createOrSyncUser($student, $newPass);
                $existing->update([
                    'user_id'        => $user->id,
                    'password'       => Hash::make($newPass),
                    'plain_password' => null,
                ]);
                $existing->temporaryPlainPassword = $newPass;
            }

            return $existing;
        }

        // 2. Generate credentials
        $username = trim((string) $student->enrollment_number);
        if (empty($username)) {
            $username = StudentDetail::generateEnrollmentNumber();
            $student->update(['enrollment_number' => $username]);
        }

        $plainPassword = self::generateRandomPassword();
        $hashedPassword = Hash::make($plainPassword);

        // 3. Create or find linked user in users table
        $user = self::createOrSyncUser($student, $plainPassword);

        // 4. Create student_auth record (do not persist plaintext password in DB)
        $authRecord = self::create([
            'student_detail_id' => $student->id,
            'user_id'           => $user ? $user->id : null,
            'username'          => $username,
            'password'          => $hashedPassword,
            'plain_password'    => null,
            'status'            => $student->status ?? 'active',
        ]);
        $authRecord->temporaryPlainPassword = $plainPassword;

        return $authRecord;
    }

    /**
     * Helper to create or sync User record for the student.
     */
    protected static function createOrSyncUser(StudentDetail $student, string $plainPassword): User
    {
        $email = null;
        $cleanEnrollment = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $student->enrollment_number));

        // Use student's email if valid and not taken by someone else
        if (!empty($student->email) && filter_var($student->email, FILTER_VALIDATE_EMAIL)) {
            $existingUserWithEmail = User::where('email', strtolower($student->email))->first();
            if ($existingUserWithEmail) {
                // If it already is a student user, reuse it
                if ($existingUserWithEmail->isStudent()) {
                    $existingUserWithEmail->update([
                        'password' => Hash::make($plainPassword),
                        'name'     => $student->student_name,
                    ]);
                    return $existingUserWithEmail;
                }
            } else {
                $email = strtolower($student->email);
            }
        }

        // If email was not set or already taken by non-student, generate a unique student email
        if (!$email) {
            $baseEmail = $cleanEnrollment . '@radiclestudy.com';
            $email = $baseEmail;
            $counter = 1;
            while (User::where('email', $email)->exists()) {
                $email = $cleanEnrollment . '_' . $counter . '@radiclestudy.com';
                $counter++;
            }
        }

        return User::create([
            'name'     => $student->student_name,
            'email'    => $email,
            'password' => Hash::make($plainPassword),
            'usertype' => 'student',
        ]);
    }
}
