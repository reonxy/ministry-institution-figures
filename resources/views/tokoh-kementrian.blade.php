<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tokoh Kementerian / Lembaga</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .card-header h4{
        font-family: 'Poppins', sans-serif !important;
        font-weight: 600;
        margin: 0;
    }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4>{{ isset($figure) ? 'Edit Data Tokoh' : 'Tambah Data Tokoh' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ isset($figure) ? route('figure.update', $figure->figure_code) : route('figure.store') }}" method="POST">
                @csrf
                @if(isset($figure)) @method('PUT') @endif

                <div class="mb-3">
                    <label class="form-label">Nama Tokoh</label>
                    <input type="text" class="form-control" name="name" placeholder="Masukkan Nama Lengkap"
                        value="{{ old('name', $figure->name ?? $name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kementerian Lembaga</label>
                    <select class="form-select select2" name="minis_inst_code" id="ministryinst" required>
                        <option value="">Pilih Kementerian</option>
                        @foreach($ministries as $ministry)
                            <option value="{{ $ministry->minis_inst_code }}"
                                {{ $selectedMinistry == $ministry->minis_inst_code ? 'selected' : '' }}>
                                {{ $ministry->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" class="form-control" name="position" placeholder="Masukkan Jabatan"
                        value="{{ old('position', $figure->position ?? $position) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Golongan</label>
                    <select class="form-select select2" name="faction_id" id="faction_select">
                        <option value="">Pilih Golongan</option>
                        @foreach($factions as $faction)
                            <option value="{{ $faction->id }}"
                                {{ old('faction_id', $figure->faction_id ?? '') == $faction->id ? 'selected' : '' }}>
                                {{ $faction->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jalur</label>
                    <select class="form-select select2" name="path" id="path_select">
                        <option value="">Pilih Jalur</option>
                        @foreach($path as $p)
                            <option value="{{ $p }}" 
                                {{ old('path', $selectedPath ?? ($figure->path ?? '')) == $p ? 'selected' : '' }}>
                                {{ $p }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3" id="affiliation_container" style="display:none;">
                    <label class="form-label">Afiliasi</label>
                    <select class="form-select select2" name="party_code" id="party_select" style="display:none;">
                        <option value="">Pilih Partai</option>
                        @foreach($parties as $party)
                            <option value="{{ $party->party_code }}"
                                {{ old('party_code', $figure->party_code ?? '') == $party->party_code ? 'selected' : '' }}>
                                {{ $party->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" class="form-control" name="affiliation_name" id="affiliation_input" placeholder="Masukkan Nama Afiliasi" value="{{ old('affiliation_name', $figure->affiliation_name ?? '') }}" style="display:none;">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select class="form-select select2" name="category_id" {{ $categoryEnabled ? '' : 'disabled' }}>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $selectedCategory) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">{{ isset($figure) ? 'Update' : 'Simpan' }}</button>
                    <a href="{{ route('figure.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
<script>
$(document).ready(function () {
    $('.select2').select2({ theme: "bootstrap-5", width: '100%' });

    $(document).on('select2:open', () => {
        document.querySelector('.select2-container--open .select2-search__field').focus();
    });

    let currentFaction = "{{ old('faction_id', $figure->faction_id ?? '') }}";
    let currentPath = "{{ old('path', $figure->path ?? '') }}";
    let currentParty = "{{ old('party_code', $figure->party_code ?? '') }}";
    let currentAffiliation = "{{ old('affiliation_name', $figure->affiliation_name ?? '') }}";

    $('#ministryinst').on('change', function () {
        const selectedText = $(this).find('option:selected').text().trim().toLowerCase();
        const $category = $('[name="category_id"]');
        const $faction = $('#faction_select');

        if (selectedText === 'kementerian agama') {
            $category.prop('disabled', false);
        } else {
            $category.prop('disabled', true).val("").trigger('change');
        }

        if (!$faction.data('allOptions')) {
            $faction.data('allOptions', $faction.find('option').clone());
        }

        $faction.empty();
        let allOptions = $faction.data('allOptions');

        allOptions.each(function () {
            const id = Number($(this).val());
            if ((selectedText === 'kementerian agama' && ![1,2,3,4,5].includes(id)) ||
                (selectedText !== 'kementerian agama' && [1,2,3,4,5].includes(id) || !id)) {
                $faction.append($(this).clone());
            }
        });
        if (currentFaction) $faction.val(currentFaction).trigger('change.select2');
    });

    $('#path_select').on('change', function () {
        const selectedPath = $(this).val();
        const $affiliationContainer = $('#affiliation_container');
        const $partySelect = $('#party_select');
        const $affiliationInput = $('#affiliation_input');

        if (selectedPath === 'Partai Politik') {
            $affiliationContainer.show();
            $partySelect.show().prop('disabled', false);
            if (!$partySelect.hasClass("select2-hidden-accessible")) {
                $partySelect.select2({ theme: "bootstrap-5", width: '100%' });
            }
            $affiliationInput.hide().prop('disabled', true);
            if (currentParty) $partySelect.val(currentParty).trigger('change.select2');
        } else if (selectedPath) {
            $affiliationContainer.show();
            if ($partySelect.hasClass("select2-hidden-accessible")) $partySelect.select2('destroy');
                $partySelect.hide().prop('disabled', true);
                $affiliationInput.show().prop('disabled', false).val(currentAffiliation || '');
        } else {
            $affiliationContainer.hide();
            if ($partySelect.hasClass("select2-hidden-accessible")) $partySelect.select2('destroy');
                $partySelect.hide().prop('disabled', true).val("");
                $affiliationInput.hide().prop('disabled', true).val("");
        }
    });

    $('#ministryinst').trigger('change');
    $('#path_select').val(currentPath).trigger('change');
});
</script>
</html>

