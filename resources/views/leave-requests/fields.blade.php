<div class="workspace-form-grid">
    @include('includes.workspace-input', ['name' => 'start_date', 'label' => 'Date de début', 'value' => $leaveRequest?->start_date?->format('Y-m-d'), 'type' => 'date', 'required' => true])
    @include('includes.workspace-input', ['name' => 'end_date', 'label' => 'Date de fin', 'value' => $leaveRequest?->end_date?->format('Y-m-d'), 'type' => 'date', 'required' => true])
</div>
@include('includes.workspace-input', ['name' => 'type', 'label' => 'Type de congé', 'value' => $leaveRequest?->type, 'required' => true, 'maxlength' => 80])
<div class="workspace-field"><label for="reason">Motif</label><textarea class="workspace-input" id="reason" name="reason" rows="3" required maxlength="255">{{ old('reason', $leaveRequest?->reason) }}</textarea></div>
