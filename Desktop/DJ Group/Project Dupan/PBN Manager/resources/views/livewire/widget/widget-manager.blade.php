<div>
    <div class="form-group mt-3">
        <label for="widget">Widget</label>
        <x-select name="widget" id="widget" :options="$widgets->pluck('name', 'id')" />
    </div>
</div>
