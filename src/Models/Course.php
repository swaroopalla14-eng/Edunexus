<?php
namespace App\Models;

use MongoDB\BSON\ObjectId;

class Course {
    public ?ObjectId $id = null;
    public ?ObjectId $institution_id = null;
    public string $code;
    public string $title;
    public string $department;
    public string $program;
    public int $semester;
    public int $credits;
    public string $type; // core, elective, lab, project
    public ?ObjectId $faculty_id = null;
    public ?string $syllabusUrl = null;
    public ?string $syllabusText = null;
    public array $syllabusVector = [];
    public array $prerequisites = []; // Array of ObjectId
    public int $maxInternal = 30;
    public int $maxExternal = 70;
    public bool $isActive = true;
    public string $academicYear;
    public ?\MongoDB\BSON\UTCDateTime $createdAt = null;
    public ?\MongoDB\BSON\UTCDateTime $updatedAt = null;

    public static function fromDocument(array|object $document): self {
        $course = new self();
        $doc = (array)$document;

        $course->id = $doc['_id'] ?? null;
        $course->institution_id = $doc['institution_id'] ?? null;
        $course->code = $doc['code'] ?? '';
        $course->title = $doc['title'] ?? '';
        $course->department = $doc['department'] ?? '';
        $course->program = $doc['program'] ?? '';
        $course->semester = (int)($doc['semester'] ?? 0);
        $course->credits = (int)($doc['credits'] ?? 0);
        $course->type = $doc['type'] ?? 'core';
        $course->faculty_id = $doc['faculty_id'] ?? null;
        $course->syllabusUrl = $doc['syllabusUrl'] ?? null;
        $course->syllabusText = $doc['syllabusText'] ?? null;
        $course->syllabusVector = (array)($doc['syllabusVector'] ?? []);
        $course->prerequisites = (array)($doc['prerequisites'] ?? []);
        $course->maxInternal = (int)($doc['maxInternal'] ?? 30);
        $course->maxExternal = (int)($doc['maxExternal'] ?? 70);
        $course->isActive = $doc['isActive'] ?? true;
        $course->academicYear = $doc['academicYear'] ?? '';

        $course->createdAt = $doc['createdAt'] ?? null;
        $course->updatedAt = $doc['updatedAt'] ?? null;

        return $course;
    }

    public function toDocument(): array {
        $doc = [
            'institution_id' => $this->institution_id,
            'code' => $this->code,
            'title' => $this->title,
            'department' => $this->department,
            'program' => $this->program,
            'semester' => $this->semester,
            'credits' => $this->credits,
            'type' => $this->type,
            'faculty_id' => $this->faculty_id,
            'syllabusUrl' => $this->syllabusUrl,
            'syllabusText' => $this->syllabusText,
            'syllabusVector' => $this->syllabusVector,
            'prerequisites' => $this->prerequisites,
            'maxInternal' => $this->maxInternal,
            'maxExternal' => $this->maxExternal,
            'isActive' => $this->isActive,
            'academicYear' => $this->academicYear,
            'createdAt' => $this->createdAt ?? new \MongoDB\BSON\UTCDateTime(),
            'updatedAt' => new \MongoDB\BSON\UTCDateTime(),
        ];

        if ($this->id !== null) {
            $doc['_id'] = $this->id;
        }

        return $doc;
    }
}
