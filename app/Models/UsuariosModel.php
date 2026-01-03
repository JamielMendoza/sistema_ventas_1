<?php 
namespace App\Models;
use CodeIgniter\Model;

class UsuariosModel extends Model {
    protected $table      = 'usuarios';
    protected $primaryKey = 'id';
    // Permitimos que el sistema use estos campos
    protected $allowedFields = ['nombre', 'usuario', 'password', 'hobby','perfil'];
}