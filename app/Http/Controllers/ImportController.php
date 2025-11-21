<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Imports\ImportFactory;

use App\Imports\ImportAudit;

use Maatwebsite\Excel\Facades\Excel;


class ImportController extends Controller
{
    //

    public function GetImportFactory()
    {
        return view('imports.import_factory');
    }

    public function PostImportFactory(Request $request)
    {
        // dd($request->all());

        // Excel::import(new ImportFactory, $request->file('excal_factory')->getRealPath());


        if ($request->hasFile('excal_factory') && $request->file('excal_factory')->isValid()) {
            // الحصول على المسار الفعلي للملف
            $file = $request->file('excal_factory');
            $path = $file->getRealPath();
    
            // استيراد الملف
            Excel::import(new ImportFactory, $path);
            
            return redirect()->route('import_factory')->with('success', 'File imported successfully');

        }
        else 
        {
            // إذا لم يتم رفع الملف بنجاح
            return redirect()->route('import_factory')->with('error', 'No file uploaded or the file is invalid');

        }
    }

    public function GetImportAudit()
    {
        return view('imports.import_audit');
    }

    public function PostImportAudit(Request $request)
    {
        // dd($request->all());

        // Excel::import(new ImportFactory, $request->file('excal_factory')->getRealPath());


        if ($request->hasFile('excal_audit') && $request->file('excal_audit')->isValid()) {
            // الحصول على المسار الفعلي للملف
            $file = $request->file('excal_audit');
            $path = $file->getRealPath();
    
            // استيراد الملف
            Excel::import(new ImportAudit, $path);
            
            return redirect()->route('import_audit')->with('success', 'File imported successfully');

        }
        else 
        {
            // إذا لم يتم رفع الملف بنجاح
            return redirect()->route('import_audit')->with('error', 'No file uploaded or the file is invalid');

        }
    }
}
