<template>
    <div class="obr-svyaz">
    <transition name="fade" mode="out-in">
    <div class="wrapper-form">
      <div class="item-form-title-form"  @click="toggle($event)" ref="list1">{{ $t('FEEDBACK_TITLE_MAIN') }} <!--div key="1" @click="toggle($event)" class="down" :class="{'up':isActive === $refs.list1}"></div--> </div>
       
      <div class="form-wrap list" :class="{'active':isActive === $refs.list1}" key="2">
      <div class="message-wrapper" v-if="showMessageFlag">
          <div class="message">
            <div class="message-tooltip">
              <p class="text">{{message.text}}</p>
            </div>
            <!--a @click="showBlock" id="linkvis" class="linkvis" href="#">Написать ещё...</a-->
          </div>
        </div>
        <div class="form" v-if="showHideForm">
          <div class="item-form" >
            <!--div class="item-form-title">{{ $t('FEEDBACK_NAME') }}</div-->
            <div class="messages2">{{ validation.firstError('formData.name') }}</div>
            <input
              type="text"
              autocomplete="name"
              v-model="formData.name"
              :placeholder="this.$t('FEEDBACK_NAME')"
              :class="{'error': validation.hasError('formData.name')}"
            >
          </div>
          <div class="item-form" >
            <!--div class="item-form-title">{{ $t('FEEDBACK_COMPANY') }}</div-->
            <div class="messages2">{{ validation.firstError('formData.company') }}</div>
            <input
              type="text"
              v-model="formData.company"
              :placeholder="this.$t('FEEDBACK_INN')"
              :class="{'error': validation.hasError('formData.company')}"
            >
          </div>
          <div class="item-form" >
            <!--div class="item-form-title">{{ $t('ACCOUNT_PAGE_PERSONAL_TITLE_CITY') }}</div-->
            <div class="messages2">{{ validation.firstError('formData.city') }}</div>
            <input
              type="text"
              v-model="formData.city"
              :placeholder="this.$t('ACCOUNT_PAGE_PERSONAL_TITLE_CITY')"
              :class="{'error': validation.hasError('formData.city')}"
            >
          </div>
          
          <div class="item-form selinput">
            <div class="messages2">{{ validation.firstError('formData.office') }}</div>
            <!--div class="item-form-title">{{ $t('FEEDBACK_CLOSEST_OFFICE') }}</div-->
            <!--select v-model="formData.office">
            <option v-for="office in $t('OFFICES', { returnObjects: true })" :key="office">{{ office }}</option>
            </select-->
            <custom-select :default="this.$t('FEEDBACK_CLOSEST_OFFICE')" :options="formData.office" v-model="selected"/>
          </div>
          
          <div class="item-form" >
            <!--div class="item-form-title">{{ $t('FEEDBACK_PHONE') }}</div-->
            <div class="messages2">{{ validation.firstError('formData.phone') }}</div>
            <input
              type="tel"
              autocomplete="tel"
              v-mask="phoneMask"
              @input="changeMask()"
              placeholder="+7 (999) 999-00-00"
              v-model="formData.phone"
              :class="{'error': validation.hasError('formData.phone')}"
            >
          </div>
          <div class="item-form" >
          <!--div class="item-form-title">{{ $t('FEEDBACK_EMAIL') }}</div-->
           <div class="messages2">{{ validation.firstError('formData.email') }}</div>
          <input
            type="email"
            autocomplete="email"
            placeholder="example@gmail.com"
            v-model="formData.email"
            :class="{'error': validation.hasError('formData.email')}"
          >
        </div>
          <div class="item-form tema" >
            <!--div class="item-form-title">{{ $t('FEEDBACK_SUBJECT') }}</div-->
            <div class="messages2">{{ validation.firstError('formData.subject') }}</div>
            <input
              type="text"
              v-model="formData.subject"
              :placeholder="this.$t('FEEDBACK_SUBJECT')"
              :class="{'error': validation.hasError('formData.subject')}"
            >
          </div>
          <div class="item-form message" >
            <!--div class="item-form-title">{{ $t('FEEDBACK_MESSAGE') }}</div-->
            <div class="messages2">{{ validation.firstError('formData.message') }}</div>
            <textarea
              v-model="formData.message"
              :placeholder="this.$t('FEEDBACK_MESSAGE')"
              :class=" {'error': validation.hasError('formData.message')}"
            />
          </div>
          <div class="polconf">
           <div class="messages">{{ validation.firstError('formData.checked') }}</div> 
             <input type="checkbox" id="checkbox" v-model="formData.checked" :class="{'error': validation.hasError('formData.checked')}">
            <label for="checkbox" v-html="this.$t('FEEDBACK_I_AGREE')"></label>
            
          </div>
          <button @click="sendForm($event)" class="button-send-form">
            {{ $t('MODAL_REQUEST_FORM_BUTTON_SUBMIT') }}</button>
        </div>

      </div>
     
    </div>
    </transition>
  </div>
</template>
<script src="./form-main-feedback.js"></script>
<style src="./form-main-feedback.scss" lang="scss" scoped></style>
<style src="../registration-form/registration-form.scss" lang="scss" scoped></style>
