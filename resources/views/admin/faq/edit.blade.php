@extends('layout.admin')

@section('content')

<style>
    /* =========================
   Container & Layout
========================= */
.container {
    max-width: 700px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    font-family: 'Inter', sans-serif;
}

/* =========================
   Header
========================= */
.form-header {
    text-align: center;
    margin-bottom: 30px;
}

.form-header h3 {
    font-size: 28px;
    margin-bottom: 8px;
    color: #2d3748;
}

.form-header p {
    font-size: 14px;
    color: #6b7280;
}

/* =========================
   Form Groups
========================= */
.form-group {
    margin-bottom: 20px;
    position: relative;
}

.form-group label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
}

.form-group.has-icon label i {
    color: #667eea;
}

/* =========================
   Form Controls
========================= */
.form-control {
    width: 100%;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
    color: #2d3748;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.2);
    outline: none;
}

textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

/* =========================
   Buttons
========================= */
.btn-submit {
    width: 100%;
    padding: 15px;
    background: #667eea;
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102,126,234,0.4);
}

/* =========================
   Required Indicator
========================= */
.required {
    color: #e53e3e;
}

/* =========================
   Responsive
========================= */
@media (max-width: 768px) {
    .container {
        margin: 20px;
        padding: 20px;
    }

    .form-header h3 {
        font-size: 22px;
    }
}

/* =========================
   Loading Animation
========================= */
.loading {
    position: relative;
    overflow: hidden;
}

.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { left: -100%; }
    100% { left: 100%; }
}

</style>

<div class="container">
    <div class="form-header">
        <h3><i class="fas fa-edit"></i> Edit FAQ</h3>
        <p>Perbarui pertanyaan dan jawaban layanan</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.faq.update', $faq->id) }}" method="POST" id="faqForm">
        @csrf
        @method('PUT')

        <!-- Unit Kerja -->
        <div class="form-group has-icon">
            <label for="unit_kerja_id"><i class="fas fa-building"></i> Unit Kerja <span class="required">*</span></label>
            <select id="unit_kerja_id" name="unit_kerja_id" class="form-control" required>
                <option value="">-- Pilih Unit Kerja --</option>
                @foreach ($unit_kerja as $uk)
                    <option value="{{ $uk->id }}" 
                        {{ old('unit_kerja_id', $faq->unit_kerja_id) == $uk->id ? 'selected' : '' }}>
                        {{ $uk->nama_unit_kerja }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Layanan -->
        <div class="form-group has-icon">
            <label for="layanan_id"><i class="fas fa-cog"></i> Layanan <span class="required">*</span></label>
            <select id="layanan_id" name="layanan_id" class="form-control" required>
                <option value="">-- Pilih Layanan --</option>
                @foreach ($layanan as $l)
                    @if ($l->unit_kerja_id == old('unit_kerja_id', $faq->unit_kerja_id))
                        <option value="{{ $l->id }}" {{ old('layanan_id', $faq->layanan_id) == $l->id ? 'selected' : '' }}>
                            {{ $l->nama_layanan }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <!-- Sub Layanan -->
        <div class="form-group has-icon">
            <label for="sub_layanan_id"><i class="fas fa-layer-group"></i> Sub Layanan <span class="required">*</span></label>
            <select id="sub_layanan_id" name="sub_layanan_id" class="form-control" required>
                <option value="">-- Pilih Sub Layanan --</option>
                @foreach ($sub_layanan as $sl)
                    @if ($sl->layanan_id == old('layanan_id', $faq->layanan_id))
                        <option value="{{ $sl->id }}" {{ old('sub_layanan_id', $faq->sub_layanan_id) == $sl->id ? 'selected' : '' }}>
                            {{ $sl->nama_sub_layanan }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <!-- Pertanyaan -->
        <div class="form-group has-icon">
            <label for="question"><i class="fas fa-question"></i> Pertanyaan <span class="required">*</span></label>
            <textarea name="question" id="question" rows="3" class="form-control" required>{{ old('question', $faq->question) }}</textarea>
        </div>

        <!-- Jawaban -->
        <div class="form-group has-icon">
            <label for="answer"><i class="fas fa-reply"></i> Jawaban <span class="required">*</span></label>
            <textarea name="answer" id="answer" rows="5" class="form-control" required>{{ old('answer', $faq->answer) }}</textarea>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
            <i class="fas fa-save"></i> Update FAQ
        </button>
    </form>
</div>

<!-- Styles -->

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    // Load layanan berdasarkan unit kerja
    $('#unit_kerja_id').on('change', function() {
        let unitKerjaId = $(this).val();
        $('#layanan_id').html('<option value="">-- Pilih Layanan --</option>');
        $('#sub_layanan_id').html('<option value="">-- Pilih Sub Layanan --</option>');

        if(unitKerjaId) {
            $.get("{{ url('admin/faq/get-layanan') }}/" + unitKerjaId, function(data) {
                data.forEach(l => {
                    $('#layanan_id').append(`<option value="${l.id}">${l.nama_layanan}</option>`);
                });
            });
        }
    });

    // Load sub layanan berdasarkan layanan
    $('#layanan_id').on('change', function() {
        let layananId = $(this).val();
        $('#sub_layanan_id').html('<option value="">-- Pilih Sub Layanan --</option>');

        if(layananId) {
            $.get("{{ url('admin/faq/get-sublayanan') }}/" + layananId, function(data) {
                data.forEach(sl => {
                    $('#sub_layanan_id').append(`<option value="${sl.id}">${sl.nama_sub_layanan}</option>`);
                });
            });
        }
    });

    // Loading button saat submit
    $('#faqForm').on('submit', function(){
        $('#submitBtn').html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...').attr('disabled', true);
    });

    // Auto resize textarea
    $('textarea').each(function(){
        this.style.height = (this.scrollHeight) + 'px';
        $(this).on('input', function(){
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });
});
</script>
@endsection
