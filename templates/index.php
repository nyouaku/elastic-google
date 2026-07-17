<!-- templates/index.php -->
<div id="maincontainer">
  <div id="sidebar" class="sidebar">
    <div class="sidebar-header">
      <h2 class="rc-header-title">@model('header', 'title')</h2>
    </div>
    <div class="sidebar-nav">
      <a href="/" class="sidebar-item active" data-active="true">
        <i class="material-icons">inbox</i>
        <span>Inbox</span>
      </a>
      <a href="/mail" class="sidebar-item" data-active="false">
        <i class="material-icons">mail</i>
        <span>Mail</span>
      </a>
      <a href="/contacts" class="sidebar-item" data-active="false">
        <i class="material-icons">contacts</i>
        <span>Contacts</span>
      </a>
      <a href="/tasks" class="sidebar-item" data-active="false">
        <i class="material-icons">list</i>
        <span>Tasks</span>
      </a>
      <a href="/settings" class="sidebar-item" data-active="false">
        <i class="material-icons">settings</i>
        <span>Settings</span>
      </a>
    </div>
  </div>

  <div id="content" class="message-list">
    <div class="message-list-header">
      <div class="toolbar">
        <button class="toolbar-button" data-action="refresh">
          <i class="material-icons">refresh</i>
        </button>
        <button class="toolbar-button" data-action="compose">
          <i class="material-icons">compose</i>
        </button>
      </div>
    </div>

    <div class="message-list-body">
      @foreach($messages as $message)
        <div class="message-row @if($message->is_unread) unread @endif" data-message-id="{{ $message->id }}" data-action="view">
          <div class="message-column message-column-icon">
            <i class="material-icons" data-action="toggle-unread">@if($message->is_unread) unread </i>
          </div>
          <div class="message-column message-column-subject">
            <a href="/mail/{{ $message->id }}" class="message-subject">@if($message->subject) @else <No Subject> @endif</a>
          </div>
          <div class="message-column message-column-from">
            <span class="message-sender">@if($message->from) @else <System> @endif</span>
            <span class="message-sender-avatar" title="@if($message->from) @else <System> @endif">
              @if($message->avatar) <img src="images/@message->avatar" alt="Avatar" width="24" height="24" /> @else <i class="material-icons">account_circle</i> @endif
            </span>
          </div>
          <div class="message-column message-column-date">
            <span class="date">@date_format($message->date, 'M d, Y H:i')</span>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <div id="messageviewer" class="reading-pane">
    @if(isset($message))
      <div class="message-header">
        <h3 class="message-subject">@($message->subject)</h3>
        <div class="message-sender">
          <span class="message-sender-name">@($message->from)</span>
          <span class="message-sender-avatar" title="@if($message->avatar) @else <System> @endif">
            @if($message->avatar)
              <img src="images/@message->avatar" alt="Avatar" width="36" height="36" />
            @else
              <i class="material-icons">account_circle</i>
            @endif
          </span>
        </div>
      </div>

      <div class="message-body">
        @if($message->body)
          @include('partials/message_body', ['message' => $message])
        @endif

        @if($message->attachments && count($message->attachments) > 0)
          <div class="attachment-section">
            <h4 class="attachment-header">Attachments</h4>
            <div class="attachment-list">
              @foreach($message->attachments as $attachment)
                <div class="attachment-card">
                  <div class="attachment-icon">
                    @if($attachment->type == 'image')
                      <img src="images/@attachment->filename" alt="Image" width="40" height="40" />
                    @else
                      <i class="material-icons attachment-type-icon">@if($attachment->type == 'document') content_pdf @else if($attachment->type == 'spreadsheet') spreadsheet @else if($attachment->type == 'presentation') presentation @else attachment</i>
                    @endif
                  </div>
                  <div class="attachment-info">
                    <span class="attachment-name">@($attachment->filename)</span>
                    <span class="attachment-size">@($attachment->size) KB</span>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    @endif
  </div>
</div>