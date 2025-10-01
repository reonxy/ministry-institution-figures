<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Figure;
use App\Models\MinistryInstitution;
use App\Models\Category;
use App\Models\Faction;
use App\Models\Party;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FiguresImport;
use App\Exports\FiguresTemplateExport;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\HeadingRowImport;


class FigureController extends Controller
{
    public function getData(Request $request)
    {
        $figures = Figure::select([
                'figures.*',
                'ministry_institutions.name as ministry_name',
                'factions.name as faction_name',
                'categories.name as category_name',
            ])
            ->leftJoin('ministry_institutions', 'figures.minis_inst_code', '=', 'ministry_institutions.minis_inst_code')
            ->leftJoin('factions', 'figures.faction_id', '=', 'factions.id')
            ->leftJoin('categories', 'figures.category_id', '=', 'categories.id');

        return DataTables::of($figures)
            ->filter(function ($query) use ($request) {
                if ($request->ministry) {
                    $query->where('ministry_institutions.name', $request->ministry);
                }

                if ($request->path) {
                    $query->where('figures.path', $request->path);
                }

                if ($request->category) {
                    $query->where('categories.name', $request->category);
                }
            }, true)
            ->addIndexColumn()
            ->addColumn('actions', function ($figure) {
                $edit = '<a href="'.route('figure.edit', $figure->figure_code).'" class="btn btn-sm btn-warning">Edit</a>';
                $delete = '<form action="'.route('figure.destroy', $figure->figure_code).'" method="POST" style="display:inline-block;">'
                            .csrf_field().method_field('DELETE').'
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin mau hapus data ini?\')">Hapus</button>
                        </form>';
                return '<div class="d-flex justify-content-center gap-2">'.$edit.$delete.'</div>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function index() {
        $figures = Figure::with([
            'ministry_institutions',
            'faction',
            'category'
        ])->get();

        return view('home', compact('figures'));
    }

    public function create(Request $request)
    {
        $ministries = MinistryInstitution::all();
        $categories = Category::all();
        $factions = Faction::all();
        $parties = Party::all();

        $name = $request->get('name', '');
        $selectedMinistry = $request->get('minis_inst_code');
        $position = $request->get('position');
        $path = Figure::paths;
        $selectedCategory = $request->get('category_id');
        $faction_id = $request->get('faction_id');
        $affiliation = $request->get('affiliation');

        $factionEnabled = true;
        $categoryEnabled = false;

        $factions = Faction::all();

        return view('tokoh-kementrian', compact('ministries', 'categories', 'factions', 'faction_id', 'parties', 'affiliation', 'position', 'selectedMinistry','selectedCategory', 'categoryEnabled', 'factionEnabled', 'name', 'path'));
    }
    public function edit(Figure $figure)
    {
        $ministries = MinistryInstitution::all();
        $categories = Category::all();
        $factions = Faction::all();
        $parties = Party::all();
        $path = Figure::paths;

        $selectedMinistry = $figure->minis_inst_code;
        $selectedCategory = $figure->category_id;
        $faction_id = $figure->faction_id;

        $factionEnabled = true;
        $categoryEnabled = false;

        if ($selectedMinistry) {
            $ministry = MinistryInstitution::find($selectedMinistry);
            if ($ministry && $ministry->name === 'Kementerian Agama') {
                $factions = Faction::whereNotIn('id', [1,2,3,4])->get();
                $categoryEnabled = true;
            } elseif ($ministry) {
                $factions = Faction::whereIn('id', [1,2,3,4])->get();
                $categories = collect();
            }
        }

        return view('tokoh-kementrian', compact( 'figure', 'ministries', 'categories', 'factions', 'faction_id', 'parties', 'path', 'selectedMinistry', 'selectedCategory', 'categoryEnabled', 'factionEnabled'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'minis_inst_code' => 'required',
            'position' => 'required',
            'path' => 'required|in:Partai Politik,Independen,Polri,TNI,Organisasi Masyarakat',
            'party_code' => 'nullable|required_if:path,Partai Politik|exists:parties,party_code',
            'affiliation_name'=> 'nullable|string|max:255',
            'faction_id' => 'nullable|exists:factions,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $affiliationName = null;

        if ($request->path === 'Partai Politik') {
            $party = Party::findOrFail($request->party_code);
            $affiliationName = $party->name;
        } else {
            $affiliationName = $request->affiliation_name;
        }

        $exists = Figure::where('name', $request->name)
            ->where('minis_inst_code', $request->minis_inst_code)
            ->where('position', $request->position)
            ->where('path', $request->path)
            ->where('affiliation_name', $affiliationName)
            ->where('faction_id', $request->faction_id)
            ->where('category_id', $request->category_id)
            ->exists();

        if ($exists) {
            return redirect()->route('figure.index')
                ->with('error', 'Data tokoh dengan informasi yang sama sudah ada, silakan periksa kembali.');
        }

        Figure::create([
            'name' => $request->name,
            'minis_inst_code' => $request->minis_inst_code,
            'position' => $request->position,
            'path' => $request->path,
            'affiliation_name' => $affiliationName,
            'faction_id' => $request->faction_id,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('figure.index')->with('success', 'Data tokoh berhasil disimpan!');
    }

    public function update(Request $request, Figure $figure)
    {
        $request->validate([
            'name' => 'required',
            'minis_inst_code' => 'required',
            'position' => 'required',
            'path' => 'required|in:Partai Politik,Independen,Polri,TNI,Organisasi Masyarakat',
            'party_code' => 'nullable|required_if:path,Partai Politik|exists:parties,party_code',
            'affiliation_name'=> 'nullable|string|max:255',
            'faction_id' => 'nullable|exists:factions,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $affiliationName = null;

        if ($request->path === 'Partai Politik') {
            $party = Party::findOrFail($request->party_code);
            $affiliationName = $party->name;
        } else {
            $affiliationName = $request->affiliation_name;
        }

        $figure->update([
            'name' => $request->name,
            'minis_inst_code' => $request->minis_inst_code,
            'position' => $request->position,
            'path' => $request->path,
            'affiliation_name' => $affiliationName,
            'faction_id' => $request->faction_id,
            'category_id' => $request->category_id,
        ]);
        return redirect()->route('figure.index')->with('success', 'Data tokoh berhasil diperbarui!');
    }

    public function destroy(Figure $figure)
    {
        $figure->delete();

        return redirect()->route('figure.index')->with('success', 'Data tokoh berhasil dihapus!');
    }

    public function import() {
        return view('import-data');
    }

    public function figuresImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xls,xlsx'
        ]);

        $collection = Excel::toCollection(new FiguresImport, $request->file('file'))->first();

        $errors = [];
        $rowsToInsert = [];
        $expectedHeadings = ['name','minis_inst_code','position','affiliation_name','path','faction_id','category_id'];

        $firstRow = $collection->first(); 
        $fileHeadings = $firstRow ? array_keys($firstRow->toArray()) : [];

        $missing = array_diff($expectedHeadings, $fileHeadings);
        if (!empty($missing)) {
            foreach ($missing as $col) {
                $errors[] = "Kolom '$col' tidak ditemukan dalam table head.";
            }
            return redirect()->back()->withErrors($errors);
        }

        foreach ($collection as $index => $row) {
            $rowNumber = $index + 2;
            $values = $row->toArray();

            if (count($values) !== count($fileHeadings)) {
                $errors[] = "Baris $rowNumber: Jumlah data tidak sesuai. "
                    ."Diharapkan ".count($fileHeadings)." kolom, tetapi ditemukan ".count($values)." data.";
                continue;
            }

            $data = [];
            foreach ($expectedHeadings as $col) {
                $val = $row[$col] ?? null;
                $trimmed = is_null($val) ? null : trim($val);
                $data[$col] = ($trimmed === '' || strtoupper($trimmed) === 'NULL') ? null : $trimmed;
            }

            if (empty($data['name'])) $errors[] = "Baris $rowNumber: kolom 'name' wajib diisi.";
            if (empty($data['minis_inst_code'])) $errors[] = "Baris $rowNumber: kolom 'minis_inst_code' wajib diisi.";
            if (empty($data['position'])) $errors[] = "Baris $rowNumber: kolom 'position' wajib diisi.";

            if (!empty($data['minis_inst_code']) && !\App\Models\MinistryInstitution::where('minis_inst_code', $data['minis_inst_code'])->exists()) {
                $errors[] = "Baris $rowNumber: minis_inst_code '{$data['minis_inst_code']}' tidak ditemukan di database.";
            }

            if (!empty($data['faction_id']) && !\App\Models\Faction::where('id', $data['faction_id'])->exists()) {
                $errors[] = "Baris $rowNumber: faction_id '{$data['faction_id']}' tidak ditemukan di database.";
            }

            if (!empty($data['category_id']) && !\App\Models\Category::where('id', $data['category_id'])->exists()) {
                $errors[] = "Baris $rowNumber: category_id '{$data['category_id']}' tidak ditemukan di database.";
            }

            if (!empty($data['path'])) {
                $allowedPaths = \App\Models\Figure::paths;
                if (!in_array($data['path'], $allowedPaths)) {
                    $errors[] = "Baris $rowNumber: path '{$data['path']}' tidak valid. Pilihan yang diperbolehkan: " . implode(', ', $allowedPaths) . ".";
                }
            }

            $exists = Figure::where('name', $data['name'])
                ->where('minis_inst_code', $data['minis_inst_code'])
                ->where('position', $data['position'])
                ->where('path', $data['path'])
                ->where('affiliation_name', $data['affiliation_name'] ?? '')
                ->where('faction_id', $data['faction_id'] ?: null)
                ->where('category_id', $data['category_id'] ?: null)
                ->exists();

            if ($exists) {
                $errors[] = "Baris $rowNumber: Data tokoh '{$data['name']}' sudah ada di database.";
            } else {
                $rowsToInsert[] = $data;
            }
        }

        if (!empty($errors)) {
            return redirect()->back()->withErrors($errors);
        }

        foreach ($rowsToInsert as $data) {
            Figure::create($data);
        }

        $insertedCount = count($rowsToInsert);
        return redirect()->route('import.data')
            ->with('success', "Import selesai! Berhasil menambahkan $insertedCount data baru.");
    }

    public function figuresTemplate()
    {
        return Excel::download(new FiguresTemplateExport, 'template-tokoh.xlsx');
    }

    public function figuresImportSql(Request $request)
    {
        $request->validate([
            'file_sql' => 'required|mimes:sql,txt',
        ]);

        if (!$request->hasFile('file_sql')) {
            return back()->with('error', 'File SQL tidak ditemukan.');
        }

        $file = $request->file('file_sql');
        $sqlContent = file_get_contents($file->getRealPath());

        preg_match_all(
            '/INSERT\s+INTO\s+`?(\w+)`?\s*\(([^)]+)\)\s*VALUES\s*(.+?);/ims',
            $sqlContent,
            $matches,
            PREG_SET_ORDER
        );

        if (!$matches) {
            return back()->with('error', 'Tidak ada query INSERT INTO figures yang valid.');
        }

        $errors = [];
        $rowNumber = 1;
        $rowsToInsert = [];

        foreach ($matches as $match) {
            $tableName = $match[1];
            $columns = array_map('trim', explode(',', str_replace('`', '', $match[2])));
            $rowsRaw = $match[3];

            if ($tableName !== 'figures') {
                $errors[] = "Import gagal karena nama tabel salah. Gunakan tabel 'figures', bukan '$tableName'.";
                continue;
            }

            $expectedColumns = ['name','minis_inst_code','position','affiliation_name','path','faction_id','category_id'];
            foreach ($expectedColumns as $col) {
                if (!in_array($col, $columns)) {
                    $errors[] = "Kolom '$col' tidak ditemukan dalam table head.";
                }
            }

            preg_match_all('/\((.*?)\)/s', $rowsRaw, $rowMatches);
            foreach ($rowMatches[1] as $row) {
                $values = str_getcsv($row, ',', "'", "\\");
                $data = array_combine($columns, $values);

                foreach ($data as $key => $val) {
                    $trimmed = trim($val, " '\"");
                    $data[$key] = ($trimmed === '' || strtoupper($trimmed) === 'NULL') ? null : $trimmed;
                }

                $exists = Figure::where('name', trim($data['name']))
                    ->where('minis_inst_code', trim($data['minis_inst_code']))
                    ->where('position', trim($data['position']))
                    ->where('path', trim($data['path']))
                    ->where('affiliation_name', trim($data['affiliation_name'] ?? ''))
                    ->where('faction_id', $data['faction_id'] ?: null)
                    ->where('category_id', $data['category_id'] ?: null)
                    ->exists();

                if ($exists) {
                    $errors[] = "Baris $rowNumber: Data tokoh '{$data['name']}' sudah ada di database.";
                } else {
                    $rowsToInsert[] = $data;
                }

                $rowNumber++;
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors);
        }

        foreach ($rowsToInsert as $data) {
            Figure::create([
                'name' => trim($data['name']),
                'minis_inst_code' => trim($data['minis_inst_code']),
                'position' => trim($data['position']),
                'path' => trim($data['path']),
                'affiliation_name' => trim($data['affiliation_name'] ?? ''),
                'faction_id' => $data['faction_id'] ?: null,
                'category_id' => $data['category_id'] ?: null,
            ]);
        }
        $insertedCount = count($rowsToInsert);

        return back()->with('success', "Import SQL selesai! Berhasil menambahkan $insertedCount data baru");
    }
}