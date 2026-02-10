<template>
  <transition name="fade">
 
    <div v-if="show && showScrollModal" class="modal dark scrollable">
      <transition mode="out-in" name="scale">
        <feedback-modal v-if="modalType ==='feedback'" @closeModal="closeModal()"/>
        <feedback-product-modal v-if="modalType ==='feedback-product'" :data="modalData" @closeModal="closeModal()"/>
        <feedback-usl-modal v-if="modalType ==='feedback-usl-modal'" :data="modalData" @closeModal="closeModal()"/>
        <next-event-modal v-if="modalType ==='next-event'" @closeModal="closeModal()"/>
      </transition>
    </div>
 

    <div v-else-if="show" class="modal dark" >
      <transition mode="out-in" name="scale">
        <support-modal v-if="modalType==='support'"
                       key="support"
                       @closeModal="closeModal()"
                       @sendSuccess="showMessageModal($event)"/>
        <application-modal v-if="modalType==='application' && !cookie"
                           key="request"
                           :hide="userAgreement" @closeModal="closeModal()"
                           @openUserAgreement="openUserAgreement()"
                           @sendSuccess="showMessageModal($event)"/>
        <application-modal-short v-if="modalType=='application' && cookie"
                                 key="request-short"
                                 :hide="userAgreement"
                                 :managerData="modalData"
                                 @closeModal="closeModal()"
                                 @openUserAgreement="openUserAgreement()" @sendSuccess="showMessageModal($event)"/>
        <message-modal v-if="modalType==='message'" key="message" :content="messageContent" @closeModal="closeModal()"/>
        <map-modal v-if="modalType=='map'" key="map" :data="modalData" @closeModal="closeModal()"/>
        <password-modal v-if="modalType=='changePassword'" key="password"
                        @closeModal="closeModal()" @sendSuccess="showMessageModal($event)"/>
        <reset-password v-if="modalType=='resetPassword'" key="reset-password"
                        @closeModal="closeModal()" @sendSuccess="showMessageModal($event)"/>
        <terms-and-conditions v-if="modalType ==='terms-and-conditions'" @closeModal="closeModal()"/>
        <feedback-modal v-if="modalType ==='feedback'" @closeModal="closeModal()"/>
      </transition>
      <transition name="scale">
        <agreement-modal v-if="userAgreement || modalType ==='agreement'" key="agreement"
                         @closeModal="closeUserAgreement()"/>
      </transition>

    </div>

  </transition>
</template>

<script src="./modal.js"></script>
<style lang="scss" scoped src="./modal.scss"></style>
