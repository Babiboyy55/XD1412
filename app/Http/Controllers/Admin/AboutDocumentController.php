<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AboutDocumentController extends Controller
{
    private function documentMap(): array
    {
        return [
            'business_license' => 'giay-dang-ky-kinh-doanh.jpg',
            'capability' => 'cong-bo-nang-luc-thi-nghiem.pdf',
            'eligibility' => 'giay-chung-nhan-du-dieu-kien.pdf',
            'calibration' => 'giay-chung-nhan-hieu-chuan.pdf',
            'equipment' => 'danh-muc-may-moc-thiet-bi.pdf',
            'staff' => 'danh-sach-can-bo-phong-thi-nghiem.pdf',
        ];
    }

    public function edit()
    {
        $documents = $this->documentMap();

        $documentsPath = public_path('documents');
        $documentMeta = [];
        foreach ($documents as $key => $filename) {
            $fullPath = $documentsPath . DIRECTORY_SEPARATOR . $filename;
            $documentMeta[$key] = [
                'filename' => $filename,
                'exists' => File::exists($fullPath),
            ];
        }

        return view('admin.about-documents.edit', [
            'documents' => $documents,
            'documentMeta' => $documentMeta,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'business_license' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
            'capability' => 'nullable|file|mimes:pdf|max:10240',
            'eligibility' => 'nullable|file|mimes:pdf|max:10240',
            'calibration' => 'nullable|file|mimes:pdf|max:10240',
            'equipment' => 'nullable|file|mimes:pdf|max:10240',
            'staff' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $targets = $this->documentMap();

        $documentsPath = public_path('documents');
        if (!File::exists($documentsPath)) {
            File::makeDirectory($documentsPath, 0755, true);
        }

        foreach ($targets as $field => $filename) {
            if ($request->hasFile($field)) {
                $request->file($field)->move($documentsPath, $filename);
            }
        }

        return redirect()
            ->route('admin.about-documents.edit')
            ->with('success', 'Da cap nhat tai lieu gioi thieu.');
    }

    public function destroy(string $key)
    {
        $targets = $this->documentMap();
        if (!array_key_exists($key, $targets)) {
            abort(404);
        }

        $documentsPath = public_path('documents');
        $fullPath = $documentsPath . DIRECTORY_SEPARATOR . $targets[$key];
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }

        return redirect()
            ->route('admin.about-documents.edit')
            ->with('success', 'Da xoa tai lieu da chon.');
    }
}
