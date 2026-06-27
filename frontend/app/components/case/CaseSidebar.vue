<script setup lang="ts">
import type {
  BrandingId,
  BrandingProfile,
  CaseMeta,
  ProfileAccount,
  ReportType,
  ReportTypeOption,
  Workspace,
} from '../../shared/types/prototype'
import WorkspaceTabs from '../shell/WorkspaceTabs.vue'

const props = defineProps<{
  workspaces: Array<{ id: Workspace, label: string }>
  activeWorkspace: Workspace
  profileAccounts: ProfileAccount[]
  activeProfileId: string
  caseMeta: CaseMeta
  reportTypeOptions: ReportTypeOption[]
  selectedReportType: ReportType
  selectedBranding: BrandingId
  brandingProfiles: BrandingProfile[]
  qualityLabel: string
  qualityStatus: string
}>()

const emit = defineEmits<{
  selectWorkspace: [workspace: Workspace]
  selectProfile: [profileId: string]
  createProfile: []
  updateCaseField: [field: keyof CaseMeta, value: string]
  updateReportType: [reportType: ReportType]
  updateBranding: [branding: BrandingId]
}>()

const selectedReportTypeOption = computed(() => {
  return props.reportTypeOptions.find(option => option.id === props.selectedReportType) ?? props.reportTypeOptions[0]!
})

const selectedBrandingProfile = computed(() => {
  return props.brandingProfiles.find(profile => profile.id === props.selectedBranding) ?? props.brandingProfiles[0]!
})
</script>

<template>
  <aside class="sidebar" aria-label="Case Navigation">
    <section class="panel compact">
      <p class="eyebrow">Profile</p>
      <label for="profile-account">Aktives Profil</label>
      <select
        id="profile-account"
        :value="activeProfileId"
        @change="emit('selectProfile', ($event.target as HTMLSelectElement).value)"
      >
        <option
          v-for="profile in profileAccounts"
          :key="profile.id"
          :value="profile.id"
        >
          {{ profile.label }}
        </option>
      </select>
      <button type="button" class="secondary-action" @click="emit('createProfile')">
        Neues Profil anlegen
      </button>
      <p class="hint">
        Im Prototyp lokal. Spaeter wird daraus Account-, Case- und Datenbankverwaltung.
      </p>
    </section>

    <section class="panel compact case-command">
      <p class="eyebrow">Steuerung</p>
      <div class="case-command-status">
        <span :class="['status-dot', qualityStatus]" />
        <strong>{{ qualityLabel }}</strong>
      </div>
      <dl>
        <div>
          <dt>Bericht</dt>
          <dd>{{ selectedReportTypeOption.title }}</dd>
        </div>
        <div>
          <dt>Branding</dt>
          <dd>{{ selectedBrandingProfile.name }}</dd>
        </div>
        <div>
          <dt>Profilstatus</dt>
          <dd>{{ profileAccounts.find(profile => profile.id === activeProfileId)?.status ?? 'Entwurf' }}</dd>
        </div>
      </dl>
    </section>

    <section class="panel compact">
      <p class="eyebrow">Case</p>
      <label for="case-title">Titel</label>
      <input
        id="case-title"
        :value="caseMeta.title"
        type="text"
        @input="emit('updateCaseField', 'title', ($event.target as HTMLInputElement).value)"
      >

      <label for="case-subject">Schluessel</label>
      <input
        id="case-subject"
        :value="caseMeta.subjectKey"
        type="text"
        @input="emit('updateCaseField', 'subjectKey', ($event.target as HTMLInputElement).value)"
      >

      <label for="case-role">Zielrolle</label>
      <input
        id="case-role"
        :value="caseMeta.role"
        type="text"
        @input="emit('updateCaseField', 'role', ($event.target as HTMLInputElement).value)"
      >

      <label for="case-org">Organisation</label>
      <input
        id="case-org"
        :value="caseMeta.organization"
        type="text"
        @input="emit('updateCaseField', 'organization', ($event.target as HTMLInputElement).value)"
      >

      <label for="report-type">Berichtstyp</label>
      <select
        id="report-type"
        :value="selectedReportType"
        @change="emit('updateReportType', ($event.target as HTMLSelectElement).value as ReportType)"
      >
        <option
          v-for="option in reportTypeOptions"
          :key="option.id"
          :value="option.id"
        >
          {{ option.label }}
        </option>
      </select>
      <p class="hint">{{ selectedReportTypeOption.description }}</p>
    </section>

    <WorkspaceTabs
      :workspaces="workspaces"
      :active-workspace="activeWorkspace"
      @select="emit('selectWorkspace', $event)"
    />

    <section class="panel compact">
      <p class="eyebrow">Branding</p>
      <label for="branding">Report-Profil</label>
      <select
        id="branding"
        :value="selectedBranding"
        @change="emit('updateBranding', ($event.target as HTMLSelectElement).value as BrandingId)"
      >
        <option
          v-for="profile in brandingProfiles"
          :key="profile.id"
          :value="profile.id"
        >
          {{ profile.name }}
        </option>
      </select>
      <div class="brand-preview">
        <img
          v-if="selectedBrandingProfile.icon"
          :src="selectedBrandingProfile.icon"
          alt=""
        >
        <span
          v-else
          class="brand-placeholder"
          :style="{ borderColor: selectedBrandingProfile.accent, color: selectedBrandingProfile.accent }"
        >
          {{ selectedBrandingProfile.name.slice(0, 2) }}
        </span>
        <strong>{{ selectedBrandingProfile.status === 'aktiv' ? 'aktiv' : 'reserviert' }}</strong>
      </div>
      <p class="hint">{{ selectedBrandingProfile.description }}</p>
    </section>
  </aside>
</template>
