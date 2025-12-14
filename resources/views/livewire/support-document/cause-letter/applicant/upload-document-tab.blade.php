<div>
    <h4 class="mt-4">Butiran Profail Vesel</h4>

    <div class="card">
        <div class="card-body">
            <table class='w-100'>
                <th>
                    <tr>
                        <td>Bil</td>
                        <td>Nama Dokumen</td>
                        <td>Dokumen Dimuatnaik</td>
                        <td>Pengesahan</td>
                    </tr>
                </th>
                <tbody>

                    @foreach ($attachments as $attachment)
                        <tr class="mt-5" style="vertical-align: middle;">
                            <td>{{ $loop->index + 1 }}</td>
                            <td>
                                <p>
                                    Dokumen {{ Str::headline($attachment->file_reason) }} <span class='text-red'>*</span>
                                </p>
                                @if ($this->hasDocument)
                                    <a wire:click="download('{{ $attachment->id }}')" href="#" target="_blank">Muat Turun</a>
                                @endif
                            </td>
                            <td>
                                <input wire:loading.attr="disabled" {{ $this->hasDocument ? 'disabled' : '' }} class="form-control" type="file" wire:model="supportDocument" id="formFile">
                            </td>
                            <td>
                                @if ($attachment->status == 'pending' && in_array('KDP', $this->roles))
                                    <button type="button" wire:confirm="Sahkan Dokumen?" wire:click="approve('{{ $attachment->id }}')" class="btn btn-outline-light text-green"><i class="fas fa-check"></i></button>
                                    <button type="button" wire:confirm="Batal Dokumen?" wire:click="reject('{{ $attachment->id }}')" class="btn btn-outline-light text-red"><i class="fas fa-times"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    {{-- @if ($this->source == 'dalam')
                        <tr class="mt-5" style="vertical-align: middle;">
                            <td>1</td>
                            <td>
                                <p>
                                    Dokumen Sokongan <span class='text-red'>*</span>
                                </p>
                                @if ($this->hasDocument)
                                    <a wire:click="download" href="#" target="_blank">Muat Turun</a>
                                @endif
                            </td>
                            <td>
                                <input wire:loading.attr="disabled" {{ $this->hasDocument ? 'disabled' : '' }} class="form-control" type="file" wire:model="supportDocument" id="formFile">
                            </td>
                            <td>
                                @if (!$this->docStatus && !in_array('PEMOHON', $this->roles))
                                    <button type="button" wire:confirm="Sahkan Dokumen?" wire:click="approve()" class="btn btn-outline-light text-green"><i class="fas fa-check"></i></button>
                                    <button type="button" wire:confirm="Batal Dokumen?" wire:click="reject()" class="btn btn-outline-light text-red"><i class="fas fa-times"></i></button>
                                @endif
                            </td>
                        </tr>
                    @else
                        <tr class="mt-5" style="vertical-align: middle;">
                            <td>1</td>
                            <td>
                                <p>
                                    Dokumen Sokongan <span class='text-red'>*</span>
                                </p>
                                @if ($this->hasDocument)
                                    <a wire:click="download" href="#" target="_blank">Muat Turun</a>
                                @endif
                            </td>
                            <td>
                                <input wire:loading.attr="disabled" {{ $this->hasDocument ? 'disabled' : '' }} class="form-control" type="file" wire:model="supportDocument" id="formFile">
                            </td>
                            <td>
                                @if (!$this->docStatus && !in_array('PEMOHON', $this->roles))
                                    <button type="button" wire:confirm="Sahkan Dokumen?" wire:click="approve()" class="btn btn-outline-light text-green"><i class="fas fa-check"></i></button>
                                    <button type="button" wire:confirm="Batal Dokumen?" wire:click="reject()" class="btn btn-outline-light text-red"><i class="fas fa-times"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endif --}}

                </tbody>
            </table>
        </div>
        <div class="card-footer pl-0 pr-0">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <!-- Left: Print Button (if any) -->
                <div class="m-0 mb-2"></div>

                <!-- Right: Navigation Buttons -->
                <div class="d-flex justify-content-end mb-2 flex-wrap gap-2">
                    <button type="submit" wire:click="submit" wire:loading.attr="disabled" class="btn btn-warning" style="width: 120px;">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>
