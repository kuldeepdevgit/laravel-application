<div class="mb-4">
    <h3 class="h6">{{ $heading }}</h3>
    <p class="form-text">Clear the first field and save to remove a row. Empty rows at the bottom are there so you can add another.</p>
    @foreach ($entries as $index => $row)
        <div class="row g-2 align-items-end mb-2">
            @foreach ($columns as $column)
                @php
                    $key = $column['key'];
                    $input = $name.'['.$index.']['.$key.']';
                    $inputId = $name.'-'.$index.'-'.$key;
                    $current = $row[$key] ?? '';
                @endphp
                <div class="col-md">
                    <label class="form-label" for="{{ $inputId }}">{{ $column['label'] }}</label>
                    @if (($column['type'] ?? 'text') === 'select')
                        <select class="form-select" id="{{ $inputId }}" name="{{ $input }}">
                            @foreach ($column['options'] as $value => $option)
                                <option value="{{ $value }}" @selected((string) $current === (string) $value)>{{ $option }}</option>
                            @endforeach
                        </select>
                    @else
                        <input class="form-control" id="{{ $inputId }}" name="{{ $input }}" type="text" value="{{ $current }}" maxlength="500">
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
</div>
