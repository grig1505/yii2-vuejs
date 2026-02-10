<template>
  <div class="custom-select" :tabindex="tabindex" @blur="open = false">
    <div class="selected" :class="{ open: open}" @click="open = !open">
     <div v-if="selected === 'Ближайший офис' || selected === 'Closest office' || selected === '最近的办公室' || selected === 'En yakın ofis'"><div class="default">{{ selected }}</div></div>
     <div v-else>{{ selected }}</div>
    </div>
    <div class="items" :class="{ selectHide: !open }">
      <div
        v-for="(option, i) of options"
        :key="i"
        @click="
          selected = option;
          open = false;
          $emit('input', option);
        "
      >
        {{ option }}
      </div>
    </div>
  </div>
</template>
<script scoped src="./custom-select.js"></script>

<style lang="scss" scoped src="./custom-select.scss"></style>
