<template>
      <div class="contacts-page"> 
        <div class="content">
 
      <breadcrumb :pieces="[{title:this.$t('MAIN_PAGE_TITLE'), url:'/'},{title:this.$t('CONTACTS_PAGE_TITLE'), url:'/contacts'},{title:this.contacts.city, url:'/contacts/'+this.contacts.id}]"/>
 
          <div class="title"><span v-if="contacts.name">{{contacts.name}}</span></div>  
          <div class="name">{{contacts.city}} {{contacts.address}}</div>
            <div class="phone cnm">
              <a v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" :href="'tel:' + contacts.phone">{{contacts.phone}} <span v-if="contacts.phoneExt">{{$t('CONTACTS_PHONE_EXT')}} {{contacts.phoneExt}}</span></a>
            </div>
            <div class="phone cnm" v-if="contacts.fax">
              <a>{{contacts.fax}} ({{$t('CONTACTS_FAX')}})</a>
            </div>
            <div class="email cnm">
              <a v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" :href="'mailto:'+ contacts.email">{{contacts.email}}</a>
            </div>
            <div class="schema cnm" v-if="contacts.direction">
            <a v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" :href="`/images/pdf/${contacts.direction}`" class="direction">{{$t('CONTACTS_DRIVING_DIRECTIONS')}}</a>
            </div>    
      <br>
      <!-- :behaviors="['ruler']" :controls="['trafficControl']" -->
      <yandex-map @map-was-initialized="hideLoader()" :zoom="15" :coords="[contacts.latitude, contacts.longitude]" ymap-class="map-box">
      <ymap-marker marker-id="2" marker-type="placemark" :coords="[contacts.latitude, contacts.longitude]" :hint-content="contacts.name" :balloon="{header: contacts.name, body: contacts.address}" :icon="{ layout: 'default#image', imageHref: 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4NCjxzdmcgd2lkdGg9IjEwcHgiIGhlaWdodD0iMTNweCIgdmlld0JveD0iMCAwIDEwIDEzIiB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiPg0KICAgIDwhLS0gR2VuZXJhdG9yOiBza2V0Y2h0b29sIDUyLjYgKDY3NDkxKSAtIGh0dHA6Ly93d3cuYm9oZW1pYW5jb2RpbmcuY29tL3NrZXRjaCAtLT4NCiAgICA8dGl0bGU+RkRENjc1Q0MtOUM3OS00RTk0LTg5QUMtOEU0N0IxRTRGQkY0PC90aXRsZT4NCiAgICA8ZGVzYz5DcmVhdGVkIHdpdGggc2tldGNodG9vbC48L2Rlc2M+DQogICAgPGcgaWQ9ImRlc2lnbiIgc3Ryb2tlPSJub25lIiBzdHJva2Utd2lkdGg9IjEiIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCI+DQogICAgICAgIDxnIGlkPSI4XzEt0LrQvtC90YLQsNC60YLRiyIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoLTU0NS4wMDAwMDAsIC0zMzguMDAwMDAwKSIgZmlsbD0iIzAwNURBMyIgZmlsbC1ydWxlPSJub256ZXJvIj4NCiAgICAgICAgICAgIDxwYXRoIGQ9Ik01NTAsMzUxIEM1NDYuNjY2NjY3LDM0OC4xNzQyODIgNTQ1LDM0NS41MDc2MTYgNTQ1LDM0MyBDNTQ1LDM0MC4yMzg1NzYgNTQ3LjIzODU3NiwzMzggNTUwLDMzOCBDNTUyLjc2MTQyNCwzMzggNTU1LDM0MC4yMzg1NzYgNTU1LDM0MyBDNTU1LDM0NS41MDc2MTYgNTUzLjMzMzMzMywzNDguMTc0MjgyIDU1MCwzNTEgWiBNNTUwLDM0NSBDNTUxLjEwNDU2OSwzNDUgNTUyLDM0NC4xMDQ1NjkgNTUyLDM0MyBDNTUyLDM0MS44OTU0MzEgNTUxLjEwNDU2OSwzNDEgNTUwLDM0MSBDNTQ4Ljg5NTQzMSwzNDEgNTQ4LDM0MS44OTU0MzEgNTQ4LDM0MyBDNTQ4LDM0NC4xMDQ1NjkgNTQ4Ljg5NTQzMSwzNDUgNTUwLDM0NSBaIiBpZD0iaWNfcGxhY2UiPjwvcGF0aD4NCiAgICAgICAgPC9nPg0KICAgIDwvZz4NCjwvc3ZnPg==',}"
      cluster-name="1"></ymap-marker>
      </yandex-map>
      <img v-if="loader" class="loader" src="../../../assets/images/loader.svg" alt="">
          </div>

    </div>
</template>

<script  src="./index.js"></script>
<style  lang="scss" src="./index.scss"></style>
