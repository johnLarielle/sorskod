<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/books"></ion-back-button>
        </ion-buttons>
        <ion-title>{{ isEditMode ? 'Edit Book' : 'Add Book' }}</ion-title>
      </ion-toolbar>
    </ion-header>
    
    <ion-content>
      <div class="container">
        <form @submit.prevent="handleSubmit">
          <ion-item>
            <ion-label position="stacked">Title *</ion-label>
            <ion-input v-model="formData.title" required></ion-input>
          </ion-item>
          
          <ion-item>
            <ion-label position="stacked">Author *</ion-label>
            <ion-input v-model="formData.author" required></ion-input>
          </ion-item>
          
          <ion-item>
            <ion-label position="stacked">ISBN</ion-label>
            <ion-input v-model="formData.isbn"></ion-input>
          </ion-item>
          
          <ion-item>
            <ion-label position="stacked">Published Year</ion-label>
            <ion-input v-model.number="formData.published_year" type="number"></ion-input>
          </ion-item>
          
          <ion-item>
            <ion-label position="stacked">Genre</ion-label>
            <ion-select v-model="formData.genre">
              <ion-select-option value="">Select...</ion-select-option>
              <ion-select-option value="Fiction">Fiction</ion-select-option>
              <ion-select-option value="Non-Fiction">Non-Fiction</ion-select-option>
              <ion-select-option value="Science Fiction">Science Fiction</ion-select-option>
              <ion-select-option value="Fantasy">Fantasy</ion-select-option>
              <ion-select-option value="Mystery">Mystery</ion-select-option>
              <ion-select-option value="Thriller">Thriller</ion-select-option>
              <ion-select-option value="Romance">Romance</ion-select-option>
              <ion-select-option value="Horror">Horror</ion-select-option>
              <ion-select-option value="Biography">Biography</ion-select-option>
              <ion-select-option value="History">History</ion-select-option>
              <ion-select-option value="Other">Other</ion-select-option>
            </ion-select>
          </ion-item>
          
          <ion-item>
            <ion-label position="stacked">Description</ion-label>
            <ion-textarea v-model="formData.description" rows="4"></ion-textarea>
          </ion-item>
          
          <ion-item>
            <ion-label position="stacked">Cover Image URL</ion-label>
            <ion-input v-model="formData.cover_image" type="url"></ion-input>
          </ion-item>
          
          <div class="buttons">
            <ion-button expand="block" type="submit" :disabled="submitting">
              {{ submitting ? 'Saving...' : (isEditMode ? 'Update' : 'Add') }}
            </ion-button>
            <ion-button expand="block" fill="outline" @click="handleCancel">
              Cancel
            </ion-button>
          </div>
        </form>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import {
  IonPage,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonContent,
  IonButton,
  IonButtons,
  IonBackButton,
  IonItem,
  IonLabel,
  IonInput,
  IonTextarea,
  IonSelect,
  IonSelectOption,
  toastController,
  loadingController,
} from '@ionic/vue';
import { getBook, createBook, updateBook, type Book } from '../services/api';

const router = useRouter();
const route = useRoute();

const isEditMode = computed(() => !!route.params.id);
const bookId = computed(() => Number(route.params.id));

const formData = reactive<Partial<Book>>({
  title: '',
  author: '',
  isbn: '',
  published_year: undefined,
  genre: '',
  description: '',
  cover_image: '',
});

const submitting = ref(false);

onMounted(async () => {
  if (isEditMode.value) {
    const loading = await loadingController.create({ message: 'Loading...' });
    await loading.present();
    try {
      const book = await getBook(bookId.value);
      Object.assign(formData, book);
    } catch (error) {
      const toast = await toastController.create({
        message: 'Failed to load book',
        duration: 2000,
        color: 'danger',
      });
      await toast.present();
      router.push('/books');
    } finally {
      await loading.dismiss();
    }
  }
});

const handleSubmit = async () => {
  if (!formData.title || !formData.author) {
    const toast = await toastController.create({
      message: 'Title and Author are required',
      duration: 2000,
      color: 'warning',
    });
    await toast.present();
    return;
  }
  
  submitting.value = true;
  try {
    const bookData: Partial<Book> = {
      title: formData.title,
      author: formData.author,
      isbn: formData.isbn || undefined,
      published_year: formData.published_year || undefined,
      genre: formData.genre || undefined,
      description: formData.description || undefined,
      cover_image: formData.cover_image || undefined,
    };
    
    if (isEditMode.value) {
      await updateBook(bookId.value, bookData);
    } else {
      await createBook(bookData as Book);
    }
    
    const toast = await toastController.create({
      message: `Book ${isEditMode.value ? 'updated' : 'added'} successfully`,
      duration: 2000,
      color: 'success',
    });
    await toast.present();
    router.push('/books');
  } catch (error) {
    const toast = await toastController.create({
      message: `Failed to ${isEditMode.value ? 'update' : 'add'} book`,
      duration: 2000,
      color: 'danger',
    });
    await toast.present();
  } finally {
    submitting.value = false;
  }
};

const handleCancel = () => router.push('/books');
</script>

<style scoped>
.container {
  padding: 20px;
  max-width: 600px;
  margin: 0 auto;
}

ion-item {
  margin-bottom: 15px;
}

.buttons {
  margin-top: 30px;
}

.buttons ion-button {
  margin-bottom: 10px;
}
</style>

