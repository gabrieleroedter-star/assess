<script setup lang="ts">
import type { ResearchCoverageItem, ResearchSource } from '../../shared/types/prototype'

defineProps<{
  coverageItems: ResearchCoverageItem[]
  sources: ResearchSource[]
  promptCopied: boolean
  compiledPrompt: string
}>()

const emit = defineEmits<{
  copyPrompt: []
}>()
</script>

<template>
  <section class="panel research-workflow">
    <div class="prompt-header">
      <div>
        <p class="eyebrow">Research Workflow</p>
        <h3>Background-Check entscheidungsreif fuehren</h3>
        <p class="hint">
          Der Background-Check bleibt bewusst getrennt vom anonymisierten Assessment und wird ueber Quellenabdeckung, Fakten/Inferenz-Trennung und offene Fragen gesteuert.
        </p>
      </div>
      <button type="button" class="secondary-action inline" @click="emit('copyPrompt')">
        {{ promptCopied ? 'Prompt kopiert' : 'Prompt kopieren' }}
      </button>
    </div>

    <div class="coverage-grid">
      <article
        v-for="item in coverageItems"
        :key="item.label"
        :class="['coverage-item', item.status]"
      >
        <span>{{ item.status === 'ready' ? 'bereit' : item.status === 'blocked' ? 'fehlt' : item.status === 'warning' ? 'pruefen' : 'offen' }}</span>
        <strong>{{ item.label }}</strong>
        <p>{{ item.detail }}</p>
      </article>
    </div>

    <div class="research-source-strip">
      <article v-for="source in sources" :key="source.title" class="research-source-tile">
        <strong>{{ source.title }}</strong>
        <a :href="source.url">{{ source.url }}</a>
        <span :class="['evidence-pill', source.relevance]">{{ source.relevance }}</span>
      </article>
    </div>

    <details class="compiled-prompt">
      <summary>Finalen Prompt mit Platzhaltern anzeigen</summary>
      <pre>{{ compiledPrompt }}</pre>
    </details>
  </section>
</template>
