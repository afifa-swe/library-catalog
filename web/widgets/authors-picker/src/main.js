import { createApp } from 'vue'
import AuthorsPicker from './AuthorsPicker.vue'

document.querySelectorAll('[data-authors-picker]').forEach(mount)

const root = document.getElementById('authors-picker')
if (root) mount(root)

function mount(el) {
  if (el.__vueMounted) return
  el.__vueMounted = true
  createApp(AuthorsPicker, {
    targetSelector: el.dataset.target,
    listUrl: el.dataset.listUrl,
  }).mount(el)
}
