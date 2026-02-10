<template>
    <div class="agreement-modal" >
      <div class="close-button" @click="closeModal()">
        <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
      <div class="scrollContainer" ref="scrollBar" @click="fastScroll($event)">
        <div class="cursor" ref="scrollСursor" @mousedown="scrollStart($event.clientY)">
        </div>
      </div>
      <div class="title">
        {{agreement.title}}
      </div>
        <div class="text" ref="text">
          <span class="content"
                v-touch:moving="touchSroll"
                v-touch:start="touchHandler"
                @wheel="scrollMouse($event)"
                ref="content"
                v-html="agreement.content"></span>
        </div>
      <div class="button-close" @click="closeModal()">
          {{$t('MODAL_MESSAGE_UNDERSTAND')}}
      </div>
    </div>
</template>

<script src="./agreement-modal.js"></script>

<style src="./agreement-modal.scss" lang="scss" scoped></style>
