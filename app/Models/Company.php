<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = [
        'company_name',
        'legal_representative_name',
        'legal_representative_lastname',
        'legal_representative_dni',
        'nit',
        'person_type',
        'legal_representative_email',
        'legal_name_company',
        'legal_and_conditions',
        'processing_of_personal_data',
        'pdf_single_tax_registry',
        'pdf_bank_certificate',
        'pdf_legal_representative',
        'profile_photo',
        'account_holder_name',
        'account_holder_lastname',
        'bank_name',
        'account_type',
        'account_number',
        'billing_address',
        'billing_contact_phone_number',
        'billing_contact_email',
        'users_iduser',
    ];

    // ✔ Una compañía pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'users_iduser', 'iduser');
    }

    // ✔ Una compañía tiene muchas categorías
    public function categories()
    {
        return $this->hasMany(Category::class, 'companies_idcompany', 'idcompany');
    }

    // ✔ Una compañía tiene muchas órdenes
    public function orders()
    {
        return $this->hasMany(Orde::class, 'companies_idcompany', 'idcompany');
    }

    // ✔ Una compañía tiene muchos servicios (relación correcta)
    public function services()
    {
        return $this->hasMany(Service::class, 'companies_idcompany', 'idcompany');
    }

    // ✔ Una compañía tiene muchos productos
    public function products()
    {
        return $this->hasMany(Product::class, 'companies_idcompany', 'idcompany');
    }
}

