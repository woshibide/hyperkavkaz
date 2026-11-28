const blog = document.querySelector('[data-blog]');
const tabs = blog.querySelector('.tabs');
const categories = [...tabs.querySelectorAll('[data-category]')];
const posts = [...blog.querySelectorAll('[data-post-category]')];
const table = blog.querySelector('.blog-table');
const empty = blog.querySelector('.empty');

function render() {
  const params = new URLSearchParams(location.search);
  const selected = categories.find(link => link.dataset.category === params.get('category')) ?? categories[0];
  const category = selected.dataset.category;
  for (const link of categories) {
    if (link === selected) link.setAttribute('aria-current', 'page');
    else link.removeAttribute('aria-current');
  }

  let hasMatches = false;
  for (const post of posts) {
    post.hidden = Boolean(category) && post.dataset.postCategory !== category;
    if (!post.hidden) hasMatches = true;
  }

  empty.textContent = category ? `No posts in ${selected.textContent} yet.` : 'No posts yet.';
  empty.hidden = hasMatches;
  if (table) table.hidden = !hasMatches;
}

blog.addEventListener('click', event => {
  const link = event.target.closest('.tabs a');
  if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

  event.preventDefault();
  history.pushState(null, '', link.href);
  render();
});

window.addEventListener('popstate', render);
render();
tabs.hidden = false;
