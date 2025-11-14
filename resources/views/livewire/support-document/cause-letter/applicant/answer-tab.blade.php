  <div class="row">
      <h4 class="mt-4">Jawapan STS Permohon</h4>
      <div class="card mb-4">
          <div class="card-header">

          </div>
          <!-- /.card-header -->
          <div class="card-body p-0">
              <div class="mb-3">
                  <label for="exampleFormControlTextarea1" class="form-label">Ulasan</label>
                  <textarea class="form-control" wire:model="answer" id="exampleFormControlTextarea1" rows="3" {{ $isReadonly ? 'readonly' : '' }}></textarea>
              </div>
          </div>
          <!-- /.card-body -->

          @if (!$this->isReadonly)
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
          @endif
      </div>
  </div>
