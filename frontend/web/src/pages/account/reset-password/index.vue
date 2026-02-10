<template>
  <div class="reset-password">
    <transition name="scale" mode="out-in">
    <div class="form-password" key="password" v-if="!message">
      <div class="title">
        {{$t('MODAL_CHANGE_PASSWORD_NEW_PASSWORD_PLACEHOLDER')}}
      </div>
      <div class="item-form" >
        <div class="item-form-title">{{$t('MODAL_CHANGE_PASSWORD_NEW_PASSWORD_TITLE')}}</div>
        <input type="password" maxlength="60" :class="{'error': (validation.hasError('formData.password') || formData.password.length>=60 )}" v-model="formData.password">
      </div>
      <div class="item-form">
        <div class="item-form-title">{{$t('MODAL_CHANGE_PASSWORD_NEW_PASSWORD_AGAIN_TITLE')}}</div>
        <input type="password" maxlength="60" :class="{'error': (validation.hasError('formData.passwordAgain') || formData.passwordAgain.length>=60)}" v-model="formData.passwordAgain">
      </div>
      <div class="button-send-form" @click="send($event)"> {{$t('MODAL_CHANGE_PASSWORD_BUTTON_SAVE')}}</div>
    </div>
    <div class="message" key="success" v-if="message==='success'">
      <div class="title">
        {{$t('PASSWORD_RESET_TITLE_SUCCESS')}}
      </div>
      <div class="text">
        {{$t('PASSWORD_RESET_MESSAGE_SUCCESS')}}
      </div>
      <nuxt-link :to="localePath('index')"><div class="done">{$t('MODAL_MESSAGE_UNDERSTAND')}}</div></nuxt-link>
    </div>
    <div class="message" key="error" v-if="message==='error'">
      <div class="title">
        {{$t('PASSWORD_RESET_TITLE_ERROR')}}
      </div>
      <div class="text">
        {{$t('PASSWORD_RESET_MESSAGE_ERROR')}}
      </div>
      <nuxt-link :to="localePath('index')"><div class="done">{{$t('MODAL_MESSAGE_UNDERSTAND')}}</div></nuxt-link>
    </div>

    </transition>
  </div>
</template>

<script src="./reset-password.js"></script>

<style scoped src="./reset-password.scss" lang="scss"></style>
