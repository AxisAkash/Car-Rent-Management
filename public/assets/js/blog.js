function renderBlogs(blogs) {
  const wrap = document.getElementById('blogList');
  if (!wrap) return;
  wrap.innerHTML = blogs.map(b => `
    <article class="blog-post-card reveal is-visible">
      <div class="blog-meta"><span>${escapeHtml(b.author_name)}</span><span>${escapeHtml(b.created_at)}</span><span class="pill">${escapeHtml(b.author_role)}</span></div>
      <h3>${escapeHtml(b.title)}</h3>
      <p>${escapeHtml(b.content).replace(/\n/g,'<br>')}</p>
      ${canDeleteBlog(b) ? `<button class="nv-btn nv-btn-danger nv-btn-small" onclick="deleteBlog('${b.id}')">Delete</button>` : ''}
    </article>
  `).join('');
}
function escapeHtml(s){return String(s).replace(/[&<>'"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[c]));}
function canDeleteBlog(b){return window.currentUserRole === 'admin' || String(b.user_id) === String(window.currentUserId);}

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('blogForm');
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!validateRequired(form)) return;
    try {
      const data = await postForm(form.action, new FormData(form));
      form.reset();
      renderBlogs(data.blogs);
      notify(data.message);
    } catch(err) {
      notify(err.message || 'Could not save blog.', 'error');
    }
  });
});

window.deleteBlog = async function(id) {
  if (!confirm('Delete this blog post?')) return;
  const fd = new FormData();
  fd.append('csrf_token', csrfToken);
  try {
    const data = await postForm(`${window.blogDeleteBase}/${id}/delete`, fd);
    renderBlogs(data.blogs);
    notify(data.message);
  } catch(err) {
    notify(err.message || 'Delete failed.', 'error');
  }
};
