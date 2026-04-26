<template>
  <div class="authors-picker position-relative">
    <div v-if="selected.length" class="d-flex flex-wrap gap-1 mb-2">
      <span v-for="item in selected" :key="item.id" class="badge bg-primary d-inline-flex align-items-center">
        <span class="me-1">{{ item.text }}</span>
        <button type="button" class="btn-close btn-close-white" aria-label="Удалить" @click="remove(item)"></button>
      </span>
    </div>

    <input
      type="search"
      class="form-control"
      placeholder="Поиск автора по ФИО..."
      v-model="query"
      @focus="open = true"
      @blur="onBlur"
      autocomplete="off"
    />

    <ul
      v-if="open && results.length"
      class="list-group position-absolute w-100 shadow"
      style="z-index: 50; top: 100%;"
    >
      <li
        v-for="r in results"
        :key="r.id"
        class="list-group-item list-group-item-action"
        @mousedown.prevent="select(r)"
      >
        {{ r.text }}
      </li>
    </ul>
    <div v-if="open && !results.length && !loading && query.length >= 1" class="form-text">Не найдено</div>
    <div v-if="loading" class="form-text">Поиск...</div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue'

const props = defineProps({
  targetSelector: { type: String, required: true },
  listUrl: { type: String, required: true },
})

const target = ref(null)
const selected = ref([])
const query = ref('')
const results = ref([])
const open = ref(false)
const loading = ref(false)

let debounceTimer = null

onMounted(() => {
  target.value = document.querySelector(props.targetSelector)
  if (!target.value) return
  selected.value = Array.from(target.value.selectedOptions).map(opt => ({
    id: Number(opt.value),
    text: opt.textContent.trim(),
  }))
  target.value.style.display = 'none'
})

watch(query, () => {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(loadResults, 200)
})

async function loadResults() {
  if (!props.listUrl) return
  loading.value = true
  try {
    const sep = props.listUrl.includes('?') ? '&' : '?'
    const resp = await fetch(`${props.listUrl}${sep}q=${encodeURIComponent(query.value)}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
    })
    if (!resp.ok) {
      results.value = []
      return
    }
    const data = await resp.json()
    const selectedIds = new Set(selected.value.map(s => s.id))
    results.value = (Array.isArray(data) ? data : []).filter(r => !selectedIds.has(Number(r.id)))
  } catch (e) {
    results.value = []
  } finally {
    loading.value = false
  }
}

function select(item) {
  selected.value.push({ id: Number(item.id), text: item.text })
  results.value = results.value.filter(r => Number(r.id) !== Number(item.id))
  query.value = ''
  syncTarget()
}

function remove(item) {
  selected.value = selected.value.filter(s => s.id !== item.id)
  syncTarget()
}

function syncTarget() {
  const t = target.value
  if (!t) return
  const ids = new Set(selected.value.map(s => s.id))
  selected.value.forEach(item => {
    let opt = t.querySelector(`option[value="${item.id}"]`)
    if (!opt) {
      opt = document.createElement('option')
      opt.value = String(item.id)
      opt.textContent = item.text
      t.appendChild(opt)
    }
  })
  Array.from(t.options).forEach(opt => {
    opt.selected = ids.has(Number(opt.value))
  })
  t.dispatchEvent(new Event('change', { bubbles: true }))
}

function onBlur() {
  setTimeout(() => { open.value = false }, 150)
}
</script>
