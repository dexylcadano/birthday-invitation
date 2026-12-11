<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table): void {
            $table->string('cellphone_number', 30)->nullable()->after('full_name');
            $table->string('attendance', 20)->default('pending')->after('email');
        });

        DB::table('rsvps')->orderBy('id')->get()->each(function (object $rsvp): void {
            $guest = null;

            if ($rsvp->guest_id) {
                $guest = DB::table('guests')->where('id', $rsvp->guest_id)->first();
            }

            $email = Str::lower(trim($rsvp->email));
            $guest ??= DB::table('guests')->whereRaw('LOWER(email) = ?', [$email])->first();
            $attendance = $rsvp->attendance === 'attending'
                ? 'attending'
                : ($rsvp->attendance === 'declined' ? 'declined' : 'pending');

            if ($guest) {
                DB::table('guests')->where('id', $guest->id)->update([
                    'full_name' => $rsvp->full_name,
                    'cellphone_number' => $rsvp->cellphone_number,
                    'email' => $email,
                    'attendance' => $attendance,
                    'updated_at' => now(),
                ]);

                return;
            }

            DB::table('guests')->insert([
                'event_id' => $rsvp->event_id,
                'full_name' => $rsvp->full_name,
                'cellphone_number' => $rsvp->cellphone_number,
                'email' => $email,
                'attendance' => $attendance,
                'token' => Str::random(64),
                'notes' => null,
                'invitation_sent_at' => null,
                'unsubscribed_at' => null,
                'created_at' => $rsvp->created_at ?? now(),
                'updated_at' => now(),
            ]);
        });

        $seenEmails = [];
        DB::table('guests')->orderBy('id')->get()->each(function (object $guest) use (&$seenEmails): void {
            $email = Str::lower(trim($guest->email));

            if (! isset($seenEmails[$email])) {
                $seenEmails[$email] = $guest->id;
                DB::table('guests')->where('id', $guest->id)->update(['email' => $email]);

                return;
            }

            $keptId = $seenEmails[$email];
            $kept = DB::table('guests')->where('id', $keptId)->first();
            $attendance = in_array('attending', [$kept->attendance, $guest->attendance], true)
                ? 'attending'
                : (in_array('declined', [$kept->attendance, $guest->attendance], true) ? 'declined' : 'pending');

            DB::table('guests')->where('id', $keptId)->update([
                'cellphone_number' => $kept->cellphone_number ?: $guest->cellphone_number,
                'attendance' => $attendance,
                'notes' => $kept->notes ?: $guest->notes,
                'updated_at' => now(),
            ]);
            DB::table('guests')->where('id', $guest->id)->delete();
        });

        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('rsvp_answers');
        Schema::dropIfExists('rsvps');
        Schema::dropIfExists('rsvp_questions');
        Schema::dropIfExists('reminder_rules');
        Schema::dropIfExists('program_items');

        Schema::table('guests', function (Blueprint $table): void {
            $table->dropForeign('guests_event_id_foreign');
            $table->dropUnique('guests_event_id_email_unique');
            $table->dropUnique('guests_token_unique');
        });

        Schema::table('guests', function (Blueprint $table): void {
            $table->dropColumn([
                'event_id',
                'token',
                'invitation_sent_at',
                'unsubscribed_at',
            ]);
            $table->unique('email');
        });

        Schema::dropIfExists('events');
    }

    public function down(): void
    {
        throw new LogicException('The retired invitation, RSVP, and email data cannot be restored by rollback. Restore a database backup instead.');
    }
};
