import http from '../services/http'
import { EventBus } from '../services/eventBust'
import { cookiesService } from "../services/cookies-service"
export const state = () => ({
  departaments: [],
  currentDepartament: {
    original_id: '',
  },
  currentCategory: {
    title: '',
    files: [],
    description: '',
    manager: {
      name: '',
      phone: '',
      id: '',
    },
  },
  currentProduct: {
    parents: [],
  },
  productsList: {},
})

export const mutations = {
  setDepartaments(state, departaments) {
    state.departaments = departaments
  },
  setCurrentDepartament(state, departament) {
   cookiesService.setKey('currentDepartament', departament.id)
    state.currentDepartament = departament
  },
  setProductsList(state, products) {
    state.productsList[products.id] = products.products
    state.productsList = { ...state.productsList }
  },
  setCurrentCategory(state, category) {
    cookiesService.setKey('currentCategory', category.id)
    state.currentCategory = category
  },
  setCurrentProduct(state, product) {
    if (product === null) {
      state.currentProduct = {
        parents: [],
      },

    cookiesService.setKey('currentProduct', '')
      return
    }
    cookiesService.setKey('currentProduct', product.id)
    state.currentProduct = product
  },
}
export const actions = {
  
  getProducts({ state, commit }, id) {
    commit('setProductsList', { products: response[id].products, id: id })
    return response
  },
  async getDepartaments({ state, commit }) {
    const result = await this.$axios.$get(`/departments?hl=${this.$i18n.locale}`, { useCache: true })
      .catch((error) => {
        if (typeof error !== 'undefined' && typeof error.status !== 'undefined' && parseInt(error.status) > 0) {
          EventBus.$emit('ERROR', { errorCode: error.status })
        } else {
          EventBus.$emit('ERROR')
        }
      })

    commit('setDepartaments', result)

  },
  getDepartamentById({ state, commit }, id) {
    if (id) {
      return this.$axios.$get(`/departments/${id}?hl=${this.$i18n.locale}`, { useCache: true }).then(resp => {
        commit('setCurrentDepartament', resp)
      }).catch((error) => {
        if (typeof error !== 'undefined' && typeof error.status !== 'undefined' && parseInt(error.status) > 0) {
          EventBus.$emit('ERROR', { errorCode: error.status })
        } else {
          EventBus.$emit('ERROR')
        }
      })
    }

  },


/*   async getCategoryById({ state, commit, dispatch }, data) {
    if (typeof data.id !== 'undefined' && parseInt(data.id) > 0) {
      await dispatch('getDepartaments')
      return this.$axios.$get(`/${data.type}/${data.id}?hl=${this.$i18n.locale}`, { useCache: false }).then(resp => {
        if (!data.ignoreResult) {
          commit('setCurrentCategory', resp)
        }
        //console.log('state.departaments '+state.departaments.departament_id)
        for (const dep of state.departaments) {
          if (parseInt(dep.id) === parseInt(resp.departament_id)) {
            commit('setCurrentDepartament', dep)
            break
          }
        }
        commit('setProductsList', { products: resp.products, id: resp.id })
 
        return resp

      }).catch((error) => {
        console.log('ошибка, category by id', error.message)
        if (typeof error !== 'undefined' && typeof error.status !== 'undefined' && parseInt(error.status) > 0) {
          EventBus.$emit('ERROR', { errorCode: error.status })
        } else {
          EventBus.$emit('ERROR')
        }
      })
    }
  }, */
  async getCategoryById({ state, commit, dispatch }, data) {
    if (typeof data.id !== 'undefined' && parseInt(data.id) > 0) {
      await dispatch('getDepartaments')
      return this.$axios.$get(`/${data.type}/${data.id}?hl=${this.$i18n.locale}`, { useCache: false }).then(resp => {
        if (!data.ignoreResult) {
          commit('setCurrentCategory', resp)
        }
        for (const dep of state.departaments) {
          if (parseInt(dep.id) === parseInt(resp.departament_id)) {
            commit('setCurrentDepartament', dep)
            break
          }
        }
        commit('setProductsList', { products: resp.products, id: resp.id })
  
        return resp
      }).catch((error) => {
        console.log(`Ошибка при запросе category by id: ${data.id}, сообщение: ${error.message}`)
        if (typeof error !== 'undefined' && typeof error.status !== 'undefined' && parseInt(error.status) > 0) {
          EventBus.$emit('ERROR', { errorCode: error.status })
        } else {
          EventBus.$emit('ERROR')
        }
      })
    }
  },


/*   async  getProductById({ state, commit, dispatch }, id) {
    //debugger
   if (typeof id !== 'undefined' && parseInt(id) > 0) {
      return await this.$axios.$get(`product/${id}`,{ crossdomain: true }).then(resp => {
       
       for (const dep of state.departaments) {
          if (parseInt(dep.id) === parseInt(resp.departament.id)) {
            break
          }
        } 
        commit('setCurrentProduct', resp)
        return resp
      }).catch((error) => {
        console.log('error get product by id', error)
        if (typeof error.status !== 'undefined' && parseInt(error.status) > 0) {
          if(process.browser) {
           EventBus.$emit('ERROR', { errorCode: error.status })
          }
          } else {
            if(process.browser) {
            EventBus.$emit('ERROR')
            }
          }
      })
    } 
 
  }, */
  async getProductById({ state, commit, dispatch }, id) {
    // Проверяем, что id определён и больше 0
    if (typeof id !== 'undefined' && parseInt(id) > 0) {
      return await this.$axios.$get(`product/${id}`, { crossdomain: true })
        .then(resp => {
          // Обрабатываем ответ
          for (const dep of state.departaments) {
            if (parseInt(dep.id) === parseInt(resp.departament.id)) {
              // Здесь вы можете выполнить действия с найденным департаментом
              break;
            }
          }
          commit('setCurrentProduct', resp);
          return resp;
        })
        .catch((error) => {
          // Логируем ошибку и id, который вызывал её
          console.error(`Ошибка при получении продукта с id: ${id}`, error);
          
          // Обработка статуса ошибки
          if (typeof error.status !== 'undefined' && parseInt(error.status) > 0) {
            if (process.browser) {
              EventBus.$emit('ERROR', { errorCode: error.status });
            }
          } else {
            if (process.browser) {
              EventBus.$emit('ERROR');
            }
          }
        });
    } 
  },

  
}
