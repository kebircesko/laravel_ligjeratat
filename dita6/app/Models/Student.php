<?php
// Modeli përdoret për me komuniku me tabelën në databazë.
namespace App\Models;
// Eloquent është ORM i Laravel-it.
// ORM = mënyrë për me punu me databazë me PHP e jo direkt SQL.
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // $fillable thotë cilat fusha mund të plotësohen
    // Nëse nuk e vendos $fillable Laravel jep error për siguri:
    protected $fillable = ['name', 'email', 'message'];
}
