<script setup lang="ts">
import type { Workspace } from '../../shared/types/prototype'

defineProps<{
  workspaces: Array<{ id: Workspace, label: string }>
  activeWorkspace: Workspace
}>()

const emit = defineEmits<{
  select: [workspace: Workspace]
}>()
</script>

<template>
  <nav class="nav-tabs" aria-label="Arbeitsbereiche">
    <button
      v-for="workspaceItem in workspaces"
      :key="workspaceItem.id"
      type="button"
      :class="{ active: activeWorkspace === workspaceItem.id }"
      @click="emit('select', workspaceItem.id)"
    >
      {{ workspaceItem.label }}
    </button>
  </nav>
</template>
