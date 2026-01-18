<form method="POST" action="/admin/announcements">
    @csrf
    <input type="text" name="title" placeholder="Title" required>
    <textarea name="content" placeholder="Content" required></textarea>
    <input type="date" name="start_date" required>
    <input type="date" name="end_date" required>
    <button type="submit">Post Announcement</button>
</form>
