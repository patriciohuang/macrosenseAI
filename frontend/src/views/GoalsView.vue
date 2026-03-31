<template>
  <div class="goals-view">
    <div class="container">
      <h1>My Daily Goals</h1>
      <p class="subtitle">Set your daily nutritional goals to track your progress</p>
      
      <GoalsManager />
      
      <div class="tips-section">
        <h3>Tips for Setting Goals</h3>
        <div class="tips-grid">
          <div class="tip-card">
            <h4>🔥 Calories</h4>
            <p>Average adult needs 2000-2500 kcal per day. Adjust based on your activity level and goals.</p>
          </div>
          <div class="tip-card">
            <h4>🍞 Carbs</h4>
            <p>Aim for 45-65% of daily calories. Focus on complex carbs from whole grains, fruits, and vegetables.</p>
          </div>
          <div class="tip-card">
            <h4>💪 Protein</h4>
            <p>Aim for 0.8-1.2g per kg body weight. Higher if you're very active or building muscle.</p>
          </div>
          <div class="tip-card">
            <h4>🥑 Fat</h4>
            <p>Aim for 20-35% of daily calories. Focus on healthy fats from nuts, seeds, and olive oil.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import GoalsManager from '../components/GoalsManager.vue'
</script>

<style scoped>
.goals-view {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 40px 20px;
}

.container {
  max-width: 800px;
  margin: 0 auto;
}

h1 {
  color: white;
  text-align: center;
  margin-bottom: 8px;
  font-size: 2.5rem;
}

.subtitle {
  color: rgba(255, 255, 255, 0.9);
  text-align: center;
  margin-bottom: 40px;
  font-size: 1.1rem;
}

.tips-section {
  margin-top: 40px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 16px;
  padding: 30px;
  backdrop-filter: blur(10px);
}

.tips-section h3 {
  color: white;
  text-align: center;
  margin-bottom: 24px;
  font-size: 1.5rem;
}

.tips-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

.tip-card {
  background: rgba(255, 255, 255, 0.95);
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.tip-card h4 {
  margin: 0 0 12px 0;
  color: #2c3e50;
  font-size: 1.2rem;
}

.tip-card p {
  margin: 0;
  color: #5a6c7d;
  line-height: 1.6;
}

@media (max-width: 768px) {
  .goals-view {
    padding: 20px 16px;
  }
  
  h1 {
    font-size: 2rem;
  }
  
  .tips-grid {
    grid-template-columns: 1fr;
  }
}
</style>
