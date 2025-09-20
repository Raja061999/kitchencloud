    <div class="row">
        <div class="col-lg-12">
            <label class="input-label">
                Ingredients
            <span class="input-label-secondary"></span>
            </label>
            <input type="text"   placeholder="Enter Ingredients" data-role="tagsinput" name="ingredient[]"
                   @if($ingredient != 'null') value="{{ $ingredient }}" @endif>
        </div>
    </div>

