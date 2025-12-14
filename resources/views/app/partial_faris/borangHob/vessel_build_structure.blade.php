<input type="hidden" name="inspection_tab" value="inspection_hob_build">

{{-- Vessel Build Structure --}}
<div class="mb-3 ">
    <h5 class="mb-0">Struktur Binaan Vesel</h5>
    <small class="text-muted">
        Sila lengkapkan pematuhan dan catatan bagi setiap keperluan di bawah.
    </small>
    <hr>

    <div class="table-responsive rounded border p-3">
        <table class="table-borderless mb-0 table align-middle">
            <thead class="table-primary">
                <tr>
                    <th style="width: 5%;" class="text-center">Bil.</th>
                    <th>Keperluan</th>
                    <th style="width: 20%;">Pematuhan</th>
                    <th style="width: 30%;">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vesselBuildQuestions as $question)
                    @php
                        $oldCompliance = old("answers.$question->id.compliance");
                        $oldNotes = old("answers.$question->id.notes");
                    @endphp

                    <tr>
                        <td class="text-center">
                            {{ $question->number ?? $loop->iteration }}
                        </td>

                        <td>
                            {!! nl2br(e($question->question)) !!} <span class="text-danger"> *</span>
                        </td>

                        <td>
                            <select name="answers[{{ $question->id }}][compliance]" class="form-select" required>
                                <option value="">Sila pilih</option>
                                <option value="COMPLY" {{ $oldCompliance === 'COMPLY' ? 'selected' : '' }}>Patuh</option>
                                <option value="NOT_COMPLY" {{ $oldCompliance === 'NOT_COMPLY' ? 'selected' : '' }}>Tidak Patuh</option>
                                <option value="NA" {{ $oldCompliance === 'NA' ? 'selected' : '' }}>Tidak Berkenaan</option>
                            </select>
                        </td>

                        <td>
                            <textarea name="answers[{{ $question->id }}][notes]" class="form-control" rows="1" placeholder="Catatan">{{ $oldNotes }}</textarea>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
