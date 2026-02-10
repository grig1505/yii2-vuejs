<template>
  <span>
    <div  v-show="!showError" class="change-password-modal">
      <div class="title">{{$t('MODAL_CHANGE_PASSWORD_TILE')}}</div>
      <div class="close-button" @click="closeModal()">
        <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
      <div class="form">
        <div class="item-form">
          <div class="item-form-title">{{$t('MODAL_CHANGE_PASSWORD_OLD_PASSWORD_TITLE')}}</div>
          <input type="password"
                 v-model="formData.oldPassword"
                 maxlength="60"
                 :class="{'error': (validation.hasError('formData.oldPassword') || formData.oldPassword.length>=60)}"
                 :placeholder="$t('MODAL_CHANGE_PASSWORD_OLD_PASSWORD_PLACEHOLDER')">
        </div>
        <div class="item-form">
          <div class="item-form-title">{{$t('MODAL_CHANGE_PASSWORD_NEW_PASSWORD_TITLE')}}</div>
          <input type="password"
                 maxlength="60"
                 v-model="formData.newPassword"
                 :class="{'error': (validation.hasError('formData.newPassword') || formData.newPassword.length>=60)}"
                 :placeholder="$t('MODAL_CHANGE_PASSWORD_NEW_PASSWORD_PLACEHOLDER')">
        </div>
        <div class="item-form">
          <div class="item-form-title">{{$t('MODAL_CHANGE_PASSWORD_NEW_PASSWORD_AGAIN_TITLE')}}</div>
          <input type="password"
                 v-model="formData.newPasswordAgain"
                 maxlength="60"
                 :class="{'error': validation.hasError('formData.newPasswordAgain')}"
                 :placeholder="$t('MODAL_CHANGE_PASSWORD_NEW_PASSWORD_AGAIN_PLACEHOLDER')">
        </div>
        <button @click="save($event)">{{$t('MODAL_CHANGE_PASSWORD_BUTTON_SAVE')}}</button>
      </div>
    </div>
    <message-modal @closeModal="closeError()" v-show="showError" :content="errorMessage"/>
  </span>


</template>

<script src="./change-password-modal.js"></script>

<style scoped lang="scss" src="./change-password-modal.scss"></style>
