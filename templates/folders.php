<!-- templates/folders.php -->
<div class="sidebar-nav">
  <h3 class="rc-sidebar-title">@model('header', 'folders')</h3>
  <ul>
    @foreach($folders as $folder)
      <li>
        <a href="/mail?folder=@$folder->name" class="sidebar-item @if($folder->is_active) active @endif">
          <i class="material-icons">@($folder->icon) :hover {0} {1}</i>
          <span class="rc-nav-label">@($folder->display_name) </span>
        </a>
    @endforeach
  </ul>
</div>

<style>
.sidebar-nav h3 {
  font-size: var(--rc-skin-font-size-lg);
  font-weight: var(--rc-skin-font-weight-bold);
  margin-bottom: var(--rc-skin-spacing-xs);
  color: var(--rc-skin-text-primary);
  padding: var(--rc-skin-spacing-sm) var(--rc-skin-spacing-lg);
  background-color: var(--rc-skin-color-surface);
  border-radius: var(--rc-skin-border-radius-md);
  border-bottom: 1px solid var(--rc-skin-color-border);
}

.rc-nav-label {
  color: var(--rc-skin-text-secondary);
  margin-left: var(--rc-skin-spacing-xs);
  white-space: nowrap;
}

.sidebar-item i.material-icons {
  color: var(--rc-skin-text-secondary);
  font-size: var(--rc-skin-font-size-lg);
  width: 24px;
  text-align: center;
}
</style>

<div class="collapse" id="sidebar-collapse">
  <div class="sidebar-inner">
    @include('folders')
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const collapseItem = document.getElementById('sidebar-collapse');
  collapseItem.addEventListener('click', function() {
    this.classList.toggle('show');
  });
});
</script>