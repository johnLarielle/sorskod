<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/books"></ion-back-button>
        </ion-buttons>
        <ion-title>Delete Book</ion-title>
      </ion-toolbar>
    </ion-header>
    
    <ion-content>
      <div class="container">
        <div v-if="loading" class="loading">
          <ion-spinner></ion-spinner>
          <p>Loading book...</p>
        </div>
        
        <div v-else-if="book" class="delete-confirmation">
          <ion-card>
            <ion-card-header>
              <ion-card-title>{{ book.title }}</ion-card-title>
              <ion-card-subtitle>by {{ book.author }}</ion-card-subtitle>
            </ion-card-header>
            
            <ion-card-content>
              <p v-if="book.genre"><strong>Genre:</strong> {{ book.genre }}</p>
              <p v-if="book.published_year"><strong>Year:</strong> {{ book.published_year }}</p>
              <p v-if="book.isbn"><strong>ISBN:</strong> {{ book.isbn }}</p>
              <p v-if="book.description" class="description">{{ book.description }}</p>
            </ion-card-content>
          </ion-card>
          
          <div class="warning">
            <ion-icon :icon="warningOutline" color="danger"></ion-icon>
            <h2>Are you sure you want to delete this book?</h2>
            <p>This action cannot be undone. The book will be permanently removed from your library.</p>
          </div>
          
          <div class="buttons">
            <ion-button 
              expand="block" 
              color="danger" 
              @click="handleDelete"
              :disabled="deleting"
            >
              {{ deleting ? 'Deleting...' : 'Yes, Delete Book' }}
            </ion-button>
            <ion-button expand="block" fill="outline" @click="handleCancel">
              Cancel
            </ion-button>
          </div>
        </div>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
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
  IonCard,
  IonCardHeader,
  IonCardTitle,
  IonCardSubtitle,
  IonCardContent,
  IonIcon,
  IonSpinner,
  toastController,
} from '@ionic/vue';
import { warningOutline } from 'ionicons/icons';
import { getBook, deleteBook, type Book } from '../services/api';

const router = useRouter();
const route = useRoute();

const bookId = computed(() => Number(route.params.id));
const book = ref<Book | null>(null);
const loading = ref(true);
const deleting = ref(false);

onMounted(async () => {
  try {
    book.value = await getBook(bookId.value);
  } catch (error) {
    const toast = await toastController.create({
      message: 'Failed to load book',
      duration: 2000,
      color: 'danger',
    });
    await toast.present();
    router.push('/books');
  } finally {
    loading.value = false;
  }
});

const handleDelete = async () => {
  if (!book.value) return;
  
  deleting.value = true;
  try {
    await deleteBook(book.value.id!);
    
    const toast = await toastController.create({
      message: 'Book deleted successfully',
      duration: 2000,
      color: 'success',
    });
    await toast.present();
    router.push('/books');
  } catch (error) {
    const toast = await toastController.create({
      message: 'Failed to delete book',
      duration: 2000,
      color: 'danger',
    });
    await toast.present();
  } finally {
    deleting.value = false;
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

.loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  padding: 40px;
}

.delete-confirmation {
  padding-top: 20px;
}

.warning {
  text-align: center;
  padding: 30px 20px;
  margin: 20px 0;
  background: var(--ion-color-danger-tint);
  border-radius: 8px;
}

.warning ion-icon {
  font-size: 64px;
  margin-bottom: 15px;
}

.warning h2 {
  color: var(--ion-color-danger-shade);
  margin: 10px 0;
  font-size: 20px;
}

.warning p {
  color: var(--ion-color-danger-shade);
  margin: 10px 0;
  font-size: 14px;
}

.description {
  margin-top: 15px;
  padding-top: 15px;
  border-top: 1px solid var(--ion-color-light);
  color: var(--ion-color-medium);
}

.buttons {
  margin-top: 30px;
}

.buttons ion-button {
  margin-bottom: 10px;
}

ion-card {
  margin-bottom: 0;
}
</style>

