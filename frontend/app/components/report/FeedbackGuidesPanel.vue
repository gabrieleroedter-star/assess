<script setup lang="ts">
import type { FeedbackGuideCard } from '../../shared/types/prototype'

defineProps<{
  guides: FeedbackGuideCard[]
}>()
</script>

<template>
  <section class="panel feedback-guides-panel">
    <div>
      <p class="eyebrow">Feedback-Leitfaeden</p>
      <h3>Gesprächsfähige Ableitung aus dem Bericht</h3>
    </div>

    <div class="feedback-guide-grid">
      <article v-for="guide in guides" :key="guide.title" class="feedback-guide-card">
        <span>{{ guide.audience }}</span>
        <h4>{{ guide.title }}</h4>
        <p>{{ guide.body }}</p>
        <ul>
          <li v-for="checkpoint in guide.checkpoints" :key="checkpoint">{{ checkpoint }}</li>
        </ul>
      </article>
    </div>
  </section>
</template>
