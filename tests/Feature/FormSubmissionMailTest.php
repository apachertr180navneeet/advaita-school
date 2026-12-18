<?php

namespace Tests\Feature;

use App\Mail\FormSubmissionMail;
use App\Models\OnlineRegistration;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormSubmissionMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_admission_enquiry_form_sends_email_to_admissions_address(): void
    {
        Mail::fake();
        config(['mail.to_address' => 'admissions.advaita@gmail.com']);

        $response = $this->post(route('admission-enquiry.store'), [
            'form_source' => 'Quick Admission Enquiry Modal',
            'parent_name' => 'Suresh Kulkarni',
            'ward_name' => 'Ananya Kulkarni',
            'mobile_number' => '9876543210',
            'applying_class' => 'Class 3',
            'academic_year' => '2027-28',
            'notes' => 'Looking for CBSE admission details.',
        ]);

        $response->assertSessionHas('success');

        Mail::assertSent(FormSubmissionMail::class, function (FormSubmissionMail $mail): bool {
            return $mail->hasTo('admissions.advaita@gmail.com')
                && $mail->formTitle === 'New Admission Enquiry'
                && $mail->formSource === 'Quick Admission Enquiry Modal'
                && ($mail->fields['Form Source'] ?? null) === 'Quick Admission Enquiry Modal'
                && ($mail->fields['Child / Ward Name'] ?? null) === 'Ananya Kulkarni'
                && ($mail->fields['Mobile Number'] ?? null) === '9876543210';
        });
    }

    public function test_contact_form_sends_email_to_admissions_address_with_reply_to(): void
    {
        Mail::fake();
        config(['mail.to_address' => 'admissions.advaita@gmail.com']);

        $response = $this->post(route('contact.store'), [
            'name' => 'Meera Deshmukh',
            'email' => 'meera@example.com',
            'phone' => '9876501234',
            'subject' => 'Campus Visit',
            'message' => 'We would like to visit the campus this Saturday.',
        ]);

        $response->assertSessionHas('success');

        Mail::assertSent(FormSubmissionMail::class, function (FormSubmissionMail $mail): bool {
            return $mail->hasTo('admissions.advaita@gmail.com')
                && $mail->hasReplyTo('meera@example.com')
                && $mail->formTitle === 'New Contact Inquiry'
                && ($mail->fields['Message'] ?? null) === 'We would like to visit the campus this Saturday.';
        });
    }

    public function test_career_form_sends_email_to_admissions_address_with_resume_attachment(): void
    {
        Mail::fake();
        Storage::fake('public');
        config(['mail.to_address' => 'admissions.advaita@gmail.com']);

        $resume = UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf');

        $response = $this->post(route('careers.store'), [
            'name' => 'Priya Joshi',
            'subject' => 'TGT Science',
            'phone' => '9822011223',
            'resume' => $resume,
        ]);

        $response->assertSessionHas('success');

        Mail::assertSent(FormSubmissionMail::class, function (FormSubmissionMail $mail): bool {
            return $mail->hasTo('admissions.advaita@gmail.com')
                && $mail->formTitle === 'New Career Application'
                && count($mail->attachments()) === 1;
        });
    }

    public function test_online_registration_form_sends_email_to_admissions_address(): void
    {
        Mail::fake();
        config(['mail.to_address' => 'admissions.advaita@gmail.com']);

        $response = $this->post(route('online-registration.store'), [
            'full_name' => 'Rohan Patil',
            'email' => 'rohan.parent@example.com',
            'phone' => '9890112233',
            'applying_class' => 'Class 6',
            'academic_year' => '2027-2028',
            'father_name' => 'Vijay Patil',
            'city' => 'Parbhani',
        ]);

        $response->assertSessionHas('success');

        Mail::assertSent(FormSubmissionMail::class, function (FormSubmissionMail $mail): bool {
            return $mail->hasTo('admissions.advaita@gmail.com')
                && $mail->hasReplyTo('rohan.parent@example.com')
                && $mail->formTitle === 'New Online Student Registration'
                && ($mail->fields['Student Name'] ?? null) === 'Rohan Patil';
        });
    }

    public function test_form_submission_still_succeeds_if_mail_transport_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP connection failed'));

        $response = $this->post(route('contact.store'), [
            'name' => 'Amit Verma',
            'email' => 'amit@example.com',
            'message' => 'Testing fallback when SMTP is unavailable.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'amit@example.com',
        ]);
    }

    public function test_form_submission_mail_renders_fields_in_html(): void
    {
        $mailable = new FormSubmissionMail(
            formTitle: 'New Admission Enquiry',
            emailSubject: 'New Admission Enquiry: Kabir',
            fields: [
                'Child / Ward Name' => 'Kabir',
                'Mobile Number' => '9876543210',
                'Empty Field' => '',
            ],
        );

        $mailable->assertSeeInHtml('New Admission Enquiry');
        $mailable->assertSeeInHtml('Kabir');
        $mailable->assertSeeInHtml('9876543210');
        $mailable->assertDontSeeInHtml('Empty Field');
    }

    public function test_contact_page_and_footer_display_both_admin_emails(): void
    {
        Setting::set('site_email_primary', 'admissions.advaita@gmail.com');
        Setting::set('site_email_admissions', 'principal.advaita2019@gmail.com');

        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('admissions.advaita@gmail.com');
        $response->assertSee('principal.advaita2019@gmail.com');
    }

    public function test_contact_form_accepts_short_message_without_min_length_error(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'test',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');
    }

    public function test_online_registration_with_uploaded_documents_saves_and_attaches_files(): void
    {
        Mail::fake();
        Storage::fake('public');

        $response = $this->post(route('online-registration.store'), [
            'full_name' => 'Navneet Gehlot',
            'email' => 'navneet@example.com',
            'phone' => '9876543210',
            'applying_class' => 'Class 1',
            'doc_photo' => UploadedFile::fake()->create('photo.webp', 50, 'image/webp'),
            'doc_marksheet' => UploadedFile::fake()->create('marksheet.webp', 50, 'image/webp'),
            'doc_tc' => UploadedFile::fake()->create('tc.webp', 50, 'image/webp'),
            'doc_eligibility' => UploadedFile::fake()->create('birth.webp', 50, 'image/webp'),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('online_registrations', [
            'full_name' => 'Navneet Gehlot',
            'email' => 'navneet@example.com',
        ]);

        Mail::assertSent(FormSubmissionMail::class, function (FormSubmissionMail $mail): bool {
            return count($mail->attachments()) === 4;
        });
    }

    public function test_online_registration_success_page_renders_acknowledgement_receipt(): void
    {
        Setting::set('site_email_admissions', 'admissions.advaita@gmail.com');

        $registration = OnlineRegistration::create([
            'application_no' => 'ADV-2026-0005',
            'full_name' => 'Navneet Gehlot',
            'email' => 'navneet@example.com',
            'phone' => '9876543210',
            'applying_class' => 'Class 1',
            'academic_year' => '2027-2028',
            'father_name' => 'Father Name',
            'city' => 'Parbhani',
            'status' => 'submitted',
            'declaration_accepted' => true,
        ]);

        $response = $this->get(route('online-registration.success', $registration->application_no));

        $response->assertOk();
        $response->assertSee('ADV-2026-0005');
        $response->assertSee('Navneet Gehlot');
        $response->assertSee('Class 1');
        $response->assertSee('admissions.advaita@gmail.com');
    }
}
