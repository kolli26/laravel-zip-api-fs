<?php

namespace Tests\Feature;

use App\Mail\ZipCodesExportedMail;
use App\Models\City;
use App\Models\County;
use App\Models\ZipCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ZipCodeEmailExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_email_with_pdf_attachment_for_filtered_zip_codes(): void
    {
        Mail::fake();

        $budapestCounty = County::create(['name' => 'Budapest']);
        $gyorCounty = County::create(['name' => 'Győr-Moson-Sopron']);

        $budapestCity = City::create([
            'name' => 'Budapest',
            'county_id' => $budapestCounty->id,
        ]);

        $gyorCity = City::create([
            'name' => 'Győr',
            'county_id' => $gyorCounty->id,
        ]);

        ZipCode::create([
            'zip_code' => '1111',
            'city_id' => $budapestCity->id,
        ]);

        ZipCode::create([
            'zip_code' => '9021',
            'city_id' => $gyorCity->id,
        ]);

        $response = $this->post(route('zip-codes.export.email-pdf'), [
            'recipient' => 'demo@example.com',
            'search' => 'Győr',
        ]);

        $response
            ->assertRedirect(route('zip-codes.index', ['search' => 'Győr']))
            ->assertSessionHas('status', 'Az export PDF elküldve e-mailben.');

        Mail::assertSent(ZipCodesExportedMail::class, function (ZipCodesExportedMail $mail) {
            return $mail->hasTo('demo@example.com')
                && count($mail->attachments()) === 1;
        });
    }

    public function test_it_validates_recipient_for_email_export(): void
    {
        Mail::fake();

        $response = $this->from(route('zip-codes.index'))
            ->post(route('zip-codes.export.email-pdf'), [
                'recipient' => 'not-an-email',
            ]);

        $response
            ->assertRedirect(route('zip-codes.index'))
            ->assertSessionHasErrors(['recipient']);

        Mail::assertNothingSent();
    }
}
