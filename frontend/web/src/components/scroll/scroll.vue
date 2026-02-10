<template>
    <div class="scroll">
      <div class="scrollContainer" ref="scrollBar" @mousedown="fastScroll($event)">
        <div class="cursor" ref="scrollСursor" @mousedown="scrollStart($event.clientY)">
        </div>
      </div>
      <div class="text" ref="text">
          <span class="content"
                @touchmove.prevent=""
                v-touch:moving="touchSroll"
                v-touch:start="touchHandler"
                @wheel="scrollMouse($event)"
                ref="content"
               ><slot/></span>
      </div>
    </div>
</template>

<script src="./scroll.js"></script>
<style scoped src="./scroll.scss" lang="scss"></style>
