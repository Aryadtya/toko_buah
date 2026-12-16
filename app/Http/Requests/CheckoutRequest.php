<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest; use Illuminate\Validation\Rule;
class CheckoutRequest extends FormRequest { public function authorize(): bool{return true;} public function rules(): array{return ['alamat_id'=>['required','integer',Rule::exists('alamat','id')->where('user_id',auth()->id())],'layanan'=>['required',Rule::in(['maxim','grab'])],'metode'=>['required',Rule::in(['online','cod'])],'catatan'=>'nullable|string|max:1000'];} }
