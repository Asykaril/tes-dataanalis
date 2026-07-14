<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dataset;
use Maatwebsite\Excel\Facades\Excel;

class DatasetController extends Controller
{
    public function index()
    {
        $datasets = Dataset::latest()->get();

        return view('dataset.index', compact('datasets'));
    }

    public function create()
    {
        return view('dataset.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'excel' => 'required|mimes:xlsx,xls,csv'
        ]);

        $file = $request->file('excel');

        $filename = time().'_'.$file->getClientOriginalName();

        $file->storeAs('uploads', $filename);

        Dataset::create([

            'user_id'=>auth()->id(),

            'nama_dataset'=>$file->getClientOriginalName(),

            'nama_file'=>$filename,

            'sheet'=>'Sheet1',

            'jumlah_baris'=>0,

            'jumlah_kolom'=>0

        ]);

        return redirect()->route('dataset.index')
                ->with('success','Dataset berhasil diupload');
    }
}