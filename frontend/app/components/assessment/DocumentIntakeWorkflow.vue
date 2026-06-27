<script setup lang="ts">
import type {
  DocumentWorkflowStep,
  ReadinessCheck,
  UploadSlot,
} from '../../shared/types/prototype'

defineProps<{
  steps: DocumentWorkflowStep[]
  uploadSlots: UploadSlot[]
  uploadedFileCount: number
  missingRequiredLabels: string[]
  reportTitle: string
  reportAudience: string
  backendBusy: boolean
  backendCaseLabel: string
  backendSyncStatus: string
  backendUploadSummary: string
  backendSyncError: string
  backendDraftReadiness: string
  backendDetectedInstruments: string[]
  backendNormalizedProfiles: string[]
  backendRecommendation: string
  backendRedFlags: string[]
  backendOpenQuestions: string[]
  backendMissingInputs: string[]
  backendReadinessChecklist: ReadinessCheck[]
  documentsReviewed: boolean
}>()

const emit = defineEmits<{
  uploadFiles: [slot: UploadSlot, event: Event]
  removeUploadFile: [slot: UploadSlot, fileName: string]
  saveCase: []
  generateReport: []
  confirmReview: []
}>()
</script>

<template>
  <section class="panel document-workflow">
    <div class="upload-summary">
      <div>
        <h3>Profile und Dokumente hochladen</h3>
        <p class="hint">
          Gefuehrter Intake fuer anonymisierte Hogan-, BIP-, adPersonam-, CV- und Zeugnisdateien. Erst nach Dokumenten- und Erkennungsreview wird daraus eine belastbare Berichtsvorschau.
        </p>
      </div>
      <strong>{{ uploadedFileCount }} Dateien</strong>
    </div>

    <div class="intake-steps" aria-label="Dokumentenworkflow">
      <article
        v-for="step in steps"
        :key="step.number"
        :class="['intake-step', step.status]"
      >
        <span>{{ step.number }}</span>
        <strong>{{ step.title }}</strong>
        <p>{{ step.detail }}</p>
      </article>
    </div>

    <div class="upload-grid">
      <article v-for="slot in uploadSlots" :key="slot.id" class="upload-card">
        <div>
          <h4>{{ slot.label }}</h4>
          <p>{{ slot.description }}</p>
          <span :class="['upload-status', slot.files.length ? 'ready' : slot.required ? 'blocked' : 'warning']">
            {{ slot.files.length ? 'vorhanden' : slot.required ? 'erforderlich' : 'optional' }}
          </span>
        </div>

        <label :for="`upload-${slot.id}`" class="file-button">
          Datei auswaehlen
        </label>
        <input
          :id="`upload-${slot.id}`"
          :accept="slot.accepted"
          type="file"
          multiple
          class="file-input"
          @change="emit('uploadFiles', slot, $event)"
        >

        <ul v-if="slot.files.length" class="file-list">
          <li v-for="fileName in slot.files" :key="fileName">
            <span>{{ fileName }}</span>
            <button type="button" @click="emit('removeUploadFile', slot, fileName)">Entfernen</button>
          </li>
        </ul>
      </article>
    </div>

    <p v-if="missingRequiredLabels.length" class="quality-box warning upload-warning">
      <strong>Pflichtdokumente fehlen</strong>
      <span>Noch offen: {{ missingRequiredLabels.join(', ') }}.</span>
    </p>

    <section class="recognition-review">
      <div>
        <p class="eyebrow">Erkennungsreview</p>
        <h3>{{ documentsReviewed ? 'Dokumentenlage fachlich bestaetigt' : 'Dokumentenlage pruefen' }}</h3>
        <p>
          Erkannt: {{ backendDetectedInstruments.length ? backendDetectedInstruments.join(', ') : 'Noch keine Backend-Erkennung vorhanden.' }}
        </p>
        <p v-if="backendNormalizedProfiles.length">
          Normalisiert: {{ backendNormalizedProfiles.join(', ') }}.
        </p>
      </div>
      <button type="button" class="secondary-action inline" :disabled="!uploadedFileCount" @click="emit('confirmReview')">
        Pruefung bestaetigen
      </button>
    </section>

    <div class="generator-panel">
      <div>
        <p class="eyebrow">Generator</p>
        <h3>Bericht aus Dokumenten erstellen</h3>
        <p>
          Erstellt im Prototyp eine strukturierte Berichtsvorschau fuer
          <strong>{{ reportTitle }}</strong>.
          Die anonymisierten Texte und Uploads werden an das Laravel-Backend uebergeben.
        </p>
        <small>Zielgruppe: {{ reportAudience }}</small>
      </div>
      <div class="generator-actions">
        <button type="button" class="secondary-action inline" :disabled="backendBusy" @click="emit('saveCase')">
          Case im Backend sichern
        </button>
        <button type="button" class="primary-action" :disabled="backendBusy || Boolean(missingRequiredLabels.length)" @click="emit('generateReport')">
          {{ backendBusy ? 'Backend arbeitet ...' : 'Bericht erstellen' }}
        </button>
      </div>
    </div>

    <div class="backend-status" aria-live="polite">
      <strong>{{ backendCaseLabel }}</strong>
      <span v-if="backendSyncStatus" class="success-message">{{ backendSyncStatus }}</span>
      <span v-if="backendUploadSummary">{{ backendUploadSummary }}</span>
      <span v-if="backendSyncError" class="error-message">{{ backendSyncError }}</span>
      <span v-if="backendDraftReadiness">Draft-Status: {{ backendDraftReadiness }}</span>
      <span v-if="backendRecommendation">Empfehlung: {{ backendRecommendation }}</span>
      <span v-if="backendRedFlags.length">Red Flags: {{ backendRedFlags.length }}</span>
      <span v-if="backendOpenQuestions.length">Offene Fragen: {{ backendOpenQuestions.length }}</span>
      <span v-if="backendMissingInputs.length">Offen: {{ backendMissingInputs.join(', ') }}</span>
      <div v-if="backendReadinessChecklist.length" class="readiness-checklist">
        <article v-for="check in backendReadinessChecklist" :key="check.id" :class="['readiness-check', check.status]">
          <strong>{{ check.label }}</strong>
          <span>{{ check.status === 'fulfilled' ? 'erfuellt' : 'offen' }}</span>
          <small>{{ check.detail }}</small>
        </article>
      </div>
    </div>
  </section>
</template>
