<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    /** Admission documents (from SnZ form §11) */
    public const ADMISSION_DOCS = [
        'photo'        => 'Formal Passport-size Photo (white background)',
        'nic'          => 'NIC (Front & Back, single PDF)',
        'passport'     => 'Passport (first 4 pages + full copy)',
        'ssc'          => 'SSC / Matric – Result card & Certificate (attested)',
        'hsc'          => 'HSC / FA – Result card & Certificate (attested)',
        'diploma'      => 'Professional Diploma (if applicable)',
        'bachelors'    => 'Bachelor\'s Certificate & Transcript (HEC & MoFA attested)',
        'masters'      => 'Master\'s Certificate & Transcript (HEC & MoFA attested)',
        'ielts'        => 'IELTS / English Proficiency Certificate',
        'eng_letter'   => 'English Proficiency Letter (if applicable)',
        'cv'           => 'Curriculum Vitae (Master\'s applicants)',
        'experience'   => 'Experience Certificates (if mentioned in CV)',
    ];

    /** Visa documents (from Documents Checklist – Visa) */
    public const VISA_DOCS = [
        'visa_passport'       => 'Passport',
        'visa_police'         => 'Police Clearance Certificate',
        'visa_bank'           => 'Bank Balance Statements & Declarations',
        'visa_insurance'      => 'Insurance',
        'visa_marriage'       => 'Marriage Certificate (if married)',
        'visa_consent'        => 'Consent Form',
        'visa_hs_diploma'     => 'High School Diploma / Equivalent Certificate',
        'visa_transcripts'    => 'Academic Transcripts',
        'visa_uni_degrees'    => 'University Degrees / Diplomas',
        'visa_mediation'      => 'Mediation Letter',
        'visa_acceptance'     => 'University Acceptance Letter',
        'visa_fees'           => 'University Fees Receipt',
    ];

    public function index(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $docs = Document::where('user_id', $user->id)->get()->keyBy('slug');
        return view('portal::student.documents', [
            'admissionDocs' => self::ADMISSION_DOCS,
            'visaDocs'      => self::VISA_DOCS,
            'uploaded'      => $docs,
        ]);
    }

    public function upload(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $r->validate([
            'slug' => 'required|string',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:8192',
        ]);

        $slug = $r->input('slug');
        $label = self::ADMISSION_DOCS[$slug] ?? self::VISA_DOCS[$slug] ?? null;
        abort_unless($label, 422, 'Unknown document type');
        $category = isset(self::ADMISSION_DOCS[$slug]) ? 'admission' : 'visa';

        $path = $r->file('file')->store("documents/{$user->id}", 'public');

        // replace existing of same slug
        Document::where('user_id', $user->id)->where('slug', $slug)->delete();

        Document::create([
            'user_id'  => $user->id,
            'slug'     => $slug,
            'label'    => $label,
            'category' => $category,
            'path'     => $path,
            'original_name' => $r->file('file')->getClientOriginalName(),
        ]);

        return back()->with('ok', "Uploaded: {$label}");
    }

    public function destroy(Request $r, Document $doc)
    {
        $user = Auth::guard('portal')->user();
        abort_unless($doc->user_id === $user->id, 403);
        Storage::disk('public')->delete($doc->path);
        $doc->delete();
        return back()->with('ok', 'Document removed.');
    }
}
