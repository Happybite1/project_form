<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\ProfileResponden;
use App\Models\needs;
use Illuminate\Support\Facades\DB;
class FormController extends Controller
{   
        public function saveCheckboxData(Request $request)
    {
        // Dapatkan nilai-nilai checkbox yang dipilih
        $checkbox = $request->input('checkbox'); // Ini akan menjadi sebuah array

        // Jika tidak ada yang dipilih, nilai akan null
            // lanjut prose
            // Simpan ke basis data
            // Contoh: Menyimpan sebagai string terpisah koma
            $name = $request->input('name');
            $developer1 = implode(',', $request->input('developer_1', []));
            $developer2 = implode(',', $request->input('developer_2', []));
            $developer3 = implode(',', $request->input('developer_3', []));
            $developer4 = implode(',', $request->input('developer_4', []));
            $developer5 = implode(',', $request->input('developer_5', []));
            $developer6 = implode(',', $request->input('developer_6', []));
            $developer7 = implode(',', $request->input('developer_7', []));
            $developer8 = implode(',', $request->input('developer_8', []));
            $developer9 = implode(',', $request->input('developer_9', []));
            $developer10 = implode(',', $request->input('developer_10', []));
            $developer_value1 = implode(',', $request->input('developer_value1', []));
            $developer_value2 = implode(',', $request->input('developer_value2', []));
            $developer_value3 = implode(',', $request->input('developer_value3', []));
            $developer_value4 = implode(',', $request->input('developer_value4', []));
            $developer_value5 = implode(',', $request->input('developer_value5', []));
            $developer_value6 = implode(',', $request->input('developer_value6', []));
            $developer_value7 = implode(',', $request->input('developer_value7', []));
            $developer_value8 = implode(',', $request->input('developer_value8', []));
            $developer_value9 = implode(',', $request->input('developer_value9', []));
            $developer_value10 = implode(',', $request->input('developer_value10', []));
            $developer_properti1 = implode(',', $request->input('developer_properti1', []));
            $developer_properti2 = implode(',', $request->input('developer_properti2', []));
            $developer_properti3 = implode(',', $request->input('developer_properti3', []));
            $developer_properti4 = implode(',', $request->input('developer_properti4', []));
            $developer_properti5 = implode(',', $request->input('developer_properti5', []));
            $developer_properti6 = implode(',', $request->input('developer_properti6', []));
            $developer_properti7 = implode(',', $request->input('developer_properti7', []));
            $developer_properti8 = implode(',', $request->input('developer_properti8', []));
            $developer_properti9 = implode(',', $request->input('developer_properti9', []));
            $developer_properti10 = implode(',', $request->input('developer_properti10', []));
            $developer_properti_value1 = implode(',', $request->input('developer_properti_value1', []));
            $developer_properti_value2 = implode(',', $request->input('developer_properti_value2', []));
            $developer_properti_value3 = implode(',', $request->input('developer_properti_value3', []));
            $developer_properti_value4 = implode(',', $request->input('developer_properti_value4', []));
            $developer_properti_value5 = implode(',', $request->input('developer_properti_value5', []));
            $developer_properti_value6 = implode(',', $request->input('developer_properti_value6', []));
            $developer_properti_value7 = implode(',', $request->input('developer_properti_value7', []));
            $developer_properti_value8 = implode(',', $request->input('developer_properti_value8', []));
            $developer_properti_value9 = implode(',', $request->input('developer_properti_value9', []));
            $developer_properti_value10 = implode(',', $request->input('developer_properti_value10', []));

            // Simpan ke basis data
            DB::table('preferensi_desain_properti')->insert([
                'name'=> $name, // Sesuaikan dengan nama kolomnya
                'developer_1'=> $developer1, // Sesuaikan dengan nama kolomnya
                'developer_2'=> $developer2, // Sesuaikan dengan nama kolomnya
                'developer_3'=> $developer3, // Sesuaikan dengan nama kolomnya
                'developer_4'=> $developer4, // Sesuaikan dengan nama kolomnya
                'developer_5'=> $developer5, // Sesuaikan dengan nama kolomnya
                'developer_6'=> $developer6, // Sesuaikan dengan nama kolomnya
                'developer_7'=> $developer7, // Sesuaikan dengan nama kolomnya
                'developer_8'=> $developer8, // Sesuaikan dengan nama kolomnya
                'developer_9'=> $developer9, // Sesuaikan dengan nama kolomnya
                'developer_10'=> $developer10, // Sesuaikan dengan nama kolomnya
                'developer_value1'=> $developer_value1, // Sesuaikan dengan nama kolomnya
                'developer_value2'=> $developer_value2, // Sesuaikan dengan nama kolomnya
                'developer_value3'=> $developer_value3, // Sesuaikan dengan nama kolomnya
                'developer_value4'=> $developer_value4, // Sesuaikan dengan nama kolomnya
                'developer_value5'=> $developer_value5, // Sesuaikan dengan nama kolomnya
                'developer_value6'=> $developer_value6, // Sesuaikan dengan nama kolomnya
                'developer_value7'=> $developer_value7, // Sesuaikan dengan nama kolomnya
                'developer_value8'=> $developer_value8, // Sesuaikan dengan nama kolomnya
                'developer_value9'=> $developer_value9, // Sesuaikan dengan nama kolomnya
                'developer_value10'=> $developer_value10, // Sesuaikan dengan nama kolomnya
                'developer_properti1'=> $developer_properti1, // Sesuaikan dengan nama kolomnya
                'developer_properti2'=> $developer_properti2, // Sesuaikan dengan nama kolomnya
                'developer_properti3'=> $developer_properti3, // Sesuaikan dengan nama kolomnya
                'developer_properti4'=> $developer_properti4, // Sesuaikan dengan nama kolomnya
                'developer_properti5'=> $developer_properti5, // Sesuaikan dengan nama kolomnya
                'developer_properti6'=> $developer_properti6, // Sesuaikan dengan nama kolomnya
                'developer_properti7'=> $developer_properti7, // Sesuaikan dengan nama kolomnya
                'developer_properti8'=> $developer_properti8, // Sesuaikan dengan nama kolomnya
                'developer_properti9'=> $developer_properti9, // Sesuaikan dengan nama kolomnya
                'developer_properti10'=> $developer_properti10, // Sesuaikan dengan nama kolomnya
                'developer_properti_value1'=> $developer_properti_value1, // Sesuaikan dengan nama kolomnya
                'developer_properti_value2'=> $developer_properti_value2, // Sesuaikan dengan nama kolomnya
                'developer_properti_value3'=> $developer_properti_value3, // Sesuaikan dengan nama kolomnya
                'developer_properti_value4'=> $developer_properti_value4, // Sesuaikan dengan nama kolomnya
                'developer_properti_value5'=> $developer_properti_value5, // Sesuaikan dengan nama kolomnya
                'developer_properti_value6'=> $developer_properti_value6, // Sesuaikan dengan nama kolomnya
                'developer_properti_value7'=> $developer_properti_value7, // Sesuaikan dengan nama kolomnya
                'developer_properti_value8'=> $developer_properti_value8, // Sesuaikan dengan nama kolomnya
                'developer_properti_value9'=> $developer_properti_value9, // Sesuaikan dengan nama kolomnya
                'developer_properti_value10'=> $developer_properti_value10, // Sesuaikan dengan nama kolomnya
                // data lainnya
            ]);

            // Contoh: Menggunakan Eloquent Model
            // YourModel::create([
            //     'options_column' => $dataToSave,
            // ]);

            // dd($request->all());
            // semua proses penyimpanan 
            if (is_array($checkbox) && !empty($checkbox)) {
                return redirect('/formC')->with('success', 'Data berhasil disimpan.');
            } else {
                return redirect('/formC')->with('success', 'Data berhasil disimpan.');
                // return redirect()->back()->with('error', 'Tidak ada pilihan yang dipilih.');
            }
        }
    
    public function formC()
    {
        return view('formC');
    }

    public function formB()
    {
        return view('formB');
    }
    /**
     * Show the form for creating a new resource.
    */
    public function create()
    { 
        // return view('formB');
        return view('form');
        // return view('formB');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        ProfileResponden::create($request->except('_token'));
        // index::Form($request->except('_token'));
        return redirect('/formB');
    }

    public function submit(request $request) {
        // dd($request->all());
        // Simpan data ke database
        needs::create($request->except('_token'));

        $phone = '6281389892503';
        $message = urlencode('Halo saya disini ingin mengetahui lebih lanjut');
        
        // Redirect ke WhatsApp
        return redirect()->away("https://wa.me/$phone?text=$message");
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $profile = ProfileResponden::findOrFail($id);
        // return view('profile.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

}
