<div>
    <form class="grid grid-cols-1 gap-5" data-bs-validate novalidate>
        <div class="grid gap-5">
            <div class="form-field md:g-col-6">
                <label for="validationCustom01" class="form-label">Nome</label>
                <input type="text" class="form-control" id="validationCustom01" value="Mark Otto" wire:model='nome'
                    required aria-describedby="validationCustom01Feedback">
                <div id="validationCustom01Feedback" class="invalid-feedback">O campo não pode estar vazio</div>
            </div>
        </div>

        <div class="grid gap-5">
            <div class="form-field md:g-col-6">
                <label for="validationCustom01" class="form-label">CPF</label>
                <input type="text" class="form-control" id="validationCustom01" value="Mark Otto" wire:model='cpf'
                    required aria-describedby="validationCustom01Feedback">
                <div id="validationCustom01Feedback" class="invalid-feedback">O campo não pode estar vazio</div>
            </div>
        </div>

        <div class="grid gap-5">
            <div class="form-field md:g-col-6">
                <label for="validationCustom01" class="form-label">Email</label>
                <input type="text" class="form-control" id="validationCustom01" value="Mark Otto" wire:model='email'
                    required aria-describedby="validationCustom01Feedback">
                <div id="validationCustom01Feedback" class="invalid-feedback">O campo não pode estar vazio</div>
            </div>
        </div>


        <button class="btn-solid badge theme-primary justify-self-start" class="spinner-border" aria-hidden="true" type="submit">Submit form</button>
        
    </form>
</div>
