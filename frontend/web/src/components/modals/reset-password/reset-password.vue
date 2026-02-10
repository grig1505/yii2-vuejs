<template>
    <div class="reset-password" :class="{'hide':hide}">
      <div class="title">Восстановление пароля</div>
      <div class="form-wrap" ref="formWrap">
        <div class="form" ref="form">
          <div class="item-form">
            <div class="description">Укажите электронную почту, которую вы использовали при регистрации, и мы отправим вам ссылку для восстановления пароля</div>
          </div>
          <div class="item-form">
            <div class="item-form-title">E-MAIL</div>
            <input type="text" v-model="email">
          </div>
          <div class="button-send-form" @click="sendForm($event)">
            <!--{{$t('MODAL_REQUEST_FORM_BUTTON_SUBMIT')}}-->
            Отправить
          </div>
        </div>
        <div class="scroll-cursor" ref="scrollCursor"></div>
      </div>
      <div class="close-button" @click="closeModal()">
        <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
    </div>
</template>

<script src="./reset-password.js"></script>
<style scoped src="./reset-password.scss" lang="scss"></style>
