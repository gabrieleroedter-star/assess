<script setup lang="ts">
import type {
  DashboardAction,
  DashboardGate,
  DashboardKpi,
  DashboardStep,
  Workspace,
} from '../../shared/types/prototype'

defineProps<{
  caseTitle: string
  subjectKey: string
  role: string
  organization: string
  qualityLabel: string
  qualityDetail: string
  qualityStatus: string
  kpis: DashboardKpi[]
  steps: DashboardStep[]
  nextAction: DashboardAction
  gates: DashboardGate[]
}>()

const emit = defineEmits<{
  selectWorkspace: [workspace: Workspace]
  generateReport: []
  exportReport: []
}>()

const runAction = (action: DashboardAction) => {
  emit('selectWorkspace', action.workspace)

  if (action.kind === 'generate') {
    emit('generateReport')
    return
  }

  if (action.kind === 'export') {
    emit('exportReport')
  }
}
</script>

<template>
  <section class="dashboard-overview" aria-labelledby="dashboard-heading">
    <div class="dashboard-hero">
      <div>
        <p class="eyebrow">Case Cockpit</p>
        <h2 id="dashboard-heading">{{ caseTitle }}</h2>
        <dl class="case-facts">
          <div>
            <dt>Profil</dt>
            <dd>{{ subjectKey }}</dd>
          </div>
          <div>
            <dt>Zielrolle</dt>
            <dd>{{ role }}</dd>
          </div>
          <div>
            <dt>Organisation</dt>
            <dd>{{ organization }}</dd>
          </div>
        </dl>
      </div>

      <div :class="['quality-card', qualityStatus]">
        <span>Qualitaetsgate</span>
        <strong>{{ qualityLabel }}</strong>
        <p>{{ qualityDetail }}</p>
      </div>
    </div>

    <div class="dashboard-kpis">
      <article
        v-for="kpi in kpis"
        :key="kpi.label"
        :class="['dashboard-kpi', kpi.status]"
      >
        <span>{{ kpi.label }}</span>
        <strong>{{ kpi.value }}</strong>
        <p>{{ kpi.detail }}</p>
      </article>
    </div>

    <div class="workflow-strip" aria-label="Workflow Status">
      <button
        v-for="step in steps"
        :key="step.id"
        type="button"
        :class="['workflow-step', step.status]"
        @click="emit('selectWorkspace', step.id)"
      >
        <span>{{ step.label }}</span>
        <strong>{{ step.status === 'ready' ? 'Bereit' : step.status === 'blocked' ? 'Offen' : step.status === 'warning' ? 'Pruefen' : 'Starten' }}</strong>
        <small>{{ step.detail }}</small>
      </button>
    </div>

    <div class="next-action-bar">
      <div>
        <p class="eyebrow">Naechster sinnvoller Schritt</p>
        <strong>{{ nextAction.label }}</strong>
      </div>
      <button type="button" class="primary-action" @click="runAction(nextAction)">
        Ausfuehren
      </button>
    </div>

    <section class="governance-gates" aria-labelledby="governance-heading">
      <div class="governance-heading">
        <p class="eyebrow">Qualitaets- und Governance-Gates</p>
        <h3 id="governance-heading">Entscheidungsreife absichern</h3>
      </div>

      <div class="gate-list">
        <article
          v-for="gate in gates"
          :key="gate.label"
          :class="['gate-item', gate.status]"
        >
          <span>{{ gate.status === 'ready' ? 'Erfuellt' : gate.status === 'blocked' ? 'Blockiert' : gate.status === 'warning' ? 'Pruefen' : 'Offen' }}</span>
          <strong>{{ gate.label }}</strong>
          <p>{{ gate.detail }}</p>
        </article>
      </div>
    </section>
  </section>
</template>
