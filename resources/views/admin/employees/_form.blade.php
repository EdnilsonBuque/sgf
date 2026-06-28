@php $e = $employee ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Nome completo *</label>
        <input name="full_name" required class="form-control" value="{{ old('full_name', $e?->full_name) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Foto</label>
        <input type="file" name="photo" accept="image/*" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Email *</label>
        <input name="email" type="email" required class="form-control" value="{{ old('email', $e?->email) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Telefone</label>
        <input name="phone" class="form-control" value="{{ old('phone', $e?->phone) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">BI / Documento</label>
        <input name="document" class="form-control" value="{{ old('document', $e?->document) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Data de nascimento</label>
        <input name="birth_date" type="date" class="form-control" value="{{ old('birth_date', optional($e?->birth_date)->format('Y-m-d')) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Sexo</label>
        <select name="gender" class="form-select">
            <option value="">--</option>
            @foreach(['M'=>'Masculino','F'=>'Feminino','O'=>'Outro'] as $k=>$v)
                <option value="{{ $k }}" @selected(old('gender',$e?->gender)==$k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Endereco</label>
        <input name="address" class="form-control" value="{{ old('address', $e?->address) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Admissao *</label>
        <input name="admission_date" type="date" required class="form-control" value="{{ old('admission_date', optional($e?->admission_date)->format('Y-m-d') ?? now()->toDateString()) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Departamento</label>
        <select name="department_id" class="form-select">
            <option value="">--</option>
            @foreach($departments as $d)
                <option value="{{ $d->id }}" @selected(old('department_id',$e?->department_id)==$d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Cargo</label>
        <select name="position_id" class="form-select">
            <option value="">--</option>
            @foreach($positions as $p)
                <option value="{{ $p->id }}" @selected(old('position_id',$e?->position_id)==$p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Salario base (MT) *</label>
        <input name="salary" type="number" step="0.01" required class="form-control" value="{{ old('salary', $e?->salary ?? 0) }}">
    </div>
    @if($e)
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            @foreach(['ativo','suspenso','licenca','demitido'] as $s)
                <option value="{{ $s }}" @selected(old('status',$e->status)==$s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    @endif
    <div class="col-12">
        <label class="form-label">Observacoes</label>
        <textarea name="notes" rows="3" class="form-control">{{ old('notes', $e?->notes) }}</textarea>
    </div>
</div>
