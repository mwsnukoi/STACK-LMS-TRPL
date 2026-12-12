<?php

namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model
{
    protected $table            = 'courses';
    protected $primaryKey       = 'course_id';
    protected $allowedFields    = ['nama_mata_kuliah', 'deskripsi', 'dosen_id'];

    // Mengambil data mata kuliah beserta nama dosen pengelolanya
    public function getCoursesWithDosen()
    {
        return $this->select('courses.*, users.nama as nama_dosen')
                    ->join('users', 'users.user_id = courses.dosen_id', 'left')
                    ->findAll();
    }
}