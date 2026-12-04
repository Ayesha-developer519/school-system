<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['exam_name', 'class_id', 'exam_date'])]
class Exam extends Model
{
    use HasFactory;

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    // Wo exams jo student ke admission ke baad ke hon
    public function scopeForStudent($query, Student $student)
    {
        return $query->where('class_id', $student->class_id)
            ->whereDate('exam_date', '>=', $student->admission_date);
    }

    // Is exam ke waqt jo students class mein admit ho chuke thay
    public function eligibleStudents()
    {
        return Student::with('user')
            ->where('class_id', $this->class_id)
            ->whereDate('admission_date', '<=', $this->exam_date)
            ->orderBy('roll_number');
    }
}
