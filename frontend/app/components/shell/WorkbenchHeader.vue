<script setup lang="ts">
defineProps<{
  qualityLabel: string
  qualityStatus: string
}>()
</script>

<template>
  <header class="topbar" aria-label="Produktkopf">
    <div class="brand-lockup">
      <img src="/roedter-icon.png" alt="" class="brand-icon">
      <div>
        <p class="eyebrow">Executive and Talent Assessment Intelligence</p>
        <h1>Assessment Workbench</h1>
      </div>
    </div>
    <div class="case-status" aria-live="polite">
      <span :class="['status-dot', qualityStatus]" />
      {{ qualityLabel }}
    </div>
  </header>
</template>
