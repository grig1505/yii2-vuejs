<template>
    <div class="contacts">
    <client-only>
    <gallery :images="images" :index="index" @close="closeDrivingDirections()"/>
    </client-only>
      <page-title :title="$t('CONTACTS_PAGE_TITLE')"/>
    <div class="contacts-content">
      <!--pre>
      {{groupByCity}}
      </pre-->
       <client-only>
      <div class="contact-group" v-for="(group, index) in contacts" :key="index">
        <!--nuxt-link :to="localePath({name:'contacts-contactsId',params:{contactsId: contacts.id}})" class="contacts-title"-->
        <div class="city">{{index}}</div>
        <div v-for="(contact, index) in group" :key="index">
        <!--div class="city"><nuxt-link :to="localePath({name:'contacts-contactsId',params:{contactsId: contact.id}})" class="contacts-title">{{contact.city}}</nuxt-link></div-->  
        <div class="item-contact">
          <div class="name">
             <!--nuxt-link :to="localePath({name:'contacts-page',params:{contactsId: contacts.id}})" class="contacts-title"-->
            <a :href="`/contacts/${contact.id}`">   
            <span v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" v-if="contact.name">{{contact.name}}</span>
             </a>
          </div>
          <div class="info">
            <div class="address">
              <img src="../../assets/images/location-icon.svg" alt="" @click="openMap(contact)">
              {{contact.address}}
            </div>
            <div class="phone">
              <a @click="telephone()" :href="'tel:' + contact.phone">{{contact.phone}} <span v-if="contact.phoneExt">{{$t('CONTACTS_PHONE_EXT')}} {{contact.phoneExt}}</span></a>
            </div>
            <div class="phone" v-if="contact.fax">
              <a>{{contact.fax}} ({{$t('CONTACTS_FAX')}})</a>
            </div>
            <div class="email">
              <a :href="'mailto:'+ contact.email">{{contact.email}}</a>
            </div>
            <a v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" v-if="contact.drivingDirections" :href="`/images/pdf/${contact.drivingDirections}`" class="driving-directions">{{$t('CONTACTS_DRIVING_DIRECTIONS')}} <img src="../../assets/images/pdf.svg" alt="" class="pdf-icon"></a>
            <div v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" class="driving-directions" @click="openMap(contact)">{{$t('CONTACTS_ON_MAP')}}</div>
          </div>
          </div>

        </div>
      </div>
      </client-only>
    </div>


    </div>
</template>

<script scoped src="./contacts.js"></script>

<style scoped lang="scss" src="./contacts.scss"></style>
