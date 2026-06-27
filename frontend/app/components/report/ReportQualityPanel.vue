<script setup lang="ts">
import type { ReportQualityItem } from '../../shared/types/prototype'

defineProps<{
  items: ReportQualityItem[]
  exportReady: boolean
  finalFormatReady: boolean
  backendBusy: boolean
  backendCaseId: number | null
}>()

const emit = defineEmits<{
  exportReport: []
}>()
</script>

<template>
  <section class="panel report-quality-panel">
    <div class="prompt-header">
      <div>
        <p class="eyebrow">Report Readiness</p>
        <h3>Exportfaehigkeit pruefen</h3>
        <p class="hint">
          Diese Checks sichern ab, ob der Bericht als Client-Report, Entwicklungsbericht oder Reviewfassung sauber exportiert werden kann.
        </p>
      </div>
      <button
        type="button"
        class="primary-action"
        :disabled="!exportReady || !finalFormatReady || backendBusy"
        @click="emit('exportReport')"
      >
        {{ backendCaseId ? 'Backend-Export erstellen' : 'PDF-Dialog oeffnen' }}
      </button>
    </div>

    <div class="report-quality-grid">
      <article
        v-for="item in items"
        :key="item.label"
        :class="['report-quality-item', item.status]"
      >
        <span>{{ item.status === 'ready' ? 'erfuellt' : item.status === 'blocked' ? 'blockiert' : item.status === 'warning' ? 'pruefen' : 'offen' }}</span>
        <strong>{{ item.label }}</strong>
        <p>{{ item.detail }}</p>
      </article>
    </div>
  </section>
</template>
