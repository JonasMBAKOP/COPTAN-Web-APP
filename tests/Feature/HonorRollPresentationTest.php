<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\ClassSubject;
use App\Models\Grade;
use App\Models\Level;
use App\Models\SchoolSetting;
use App\Models\Section;
use App\Models\Sequence;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\SubjectCategory;
use App\Models\Trimester;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HonorRollPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_bulk_certificate_uses_english_school_details_and_smaller_lower_seal(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('super-admin');

        SchoolSetting::instance()->update([
            'full_name' => 'Établissement francophone',
            'full_name_en' => 'COPTAN English School',
            'motto' => 'Devise française',
            'motto_en' => 'Knowledge and success',
        ]);

        $year = AcademicYear::factory()->create(['is_active' => true]);
        $section = Section::factory()->create(['language' => 'en']);
        $level = Level::factory()->create(['section_id' => $section->id]);
        $class = ClassGroup::factory()->create([
            'academic_year_id' => $year->id,
            'level_id' => $level->id,
            'name' => 'English Test Class',
        ]);
        $trimester = Trimester::create([
            'academic_year_id' => $year->id,
            'number' => 1,
            'label' => 'Term 1',
        ]);
        $sequence = Sequence::create([
            'academic_year_id' => $year->id,
            'trimester_id' => $trimester->id,
            'number' => 1,
            'label' => 'Sequence 1',
        ]);
        $category = SubjectCategory::factory()->create();
        $subject = Subject::create([
            'subject_category_id' => $category->id,
            'code' => 'HONOR',
            'name_fr' => 'Matière de test',
            'name_en' => 'Test subject',
            'type' => 'general',
        ]);
        $classSubject = ClassSubject::create([
            'class_group_id' => $class->id,
            'subject_id' => $subject->id,
            'coefficient' => 1,
            'is_active' => true,
        ]);
        $student = Student::factory()->create();
        $enrollment = StudentEnrollment::factory()->create([
            'student_id' => $student->id,
            'academic_year_id' => $year->id,
            'class_group_id' => $class->id,
            'status' => StudentEnrollment::STATUS_ACTIVE,
        ]);
        Grade::create([
            'student_enrollment_id' => $enrollment->id,
            'class_subject_id' => $classSubject->id,
            'sequence_id' => $sequence->id,
            'grade' => 18,
        ]);

        $response = $this->actingAs($user)->post(route('bulletins.bulk-honor-rolls'), [
            'class_group_id' => $class->id,
            'type' => 'sequentiel',
            'sequence_id' => $sequence->id,
        ]);

        $response->assertOk()->assertViewIs('honor-rolls.bulk-print');
        $html = $response->getContent();
        $this->assertStringContainsString('COPTAN English School', $html);
        $this->assertStringContainsString('Knowledge and success', $html);
        $this->assertStringNotContainsString('Établissement francophone', $html);
        $this->assertStringNotContainsString('Devise française', $html);
        $this->assertStringContainsString('bottom: 4mm;', $html);
        $this->assertStringContainsString('width: 46mm;', $html);
        $this->assertStringContainsString('height: 46mm;', $html);
        $this->assertStringContainsString('bottom: 0;', $html);
        $this->assertStringContainsString('width: 34mm;', $html);
    }
}
