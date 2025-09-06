@extends('layouts.app')

@section('page-title', 'Paramètres du système')
@section('page-description', 'Configurez les paramètres de base de votre système RH')

@push('styles')
<style>
    /* Settings Content Styles */
    .settings-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .settings-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .settings-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(30px, -30px);
    }

    .settings-header h2 {
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        z-index: 1;
    }

    .settings-header p {
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }

    .settings-content {
        padding: 2rem;
    }

    .success-alert {
        background: linear-gradient(45deg, #00b894, #00cec9);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        display: none;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 15px rgba(0, 184, 148, 0.3);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .form-group {
        position: relative;
    }

    .form-group.full-width {
        grid-column: span 2;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #2d3436;
        margin-bottom: 0.8rem;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label i {
        color: #667eea;
        width: 20px;
    }

    .form-input {
        width: 100%;
        padding: 1rem 1.5rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
        font-family: inherit;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .form-input:hover {
        border-color: #dee2e6;
        background: white;
    }

    .time-input-wrapper {
        position: relative;
    }

    .time-input-wrapper::after {
        content: '\f017';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        pointer-events: none;
    }

    .form-actions {
        display: flex;
        justify-content: flex-start;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid #e9ecef;
    }

    .btn-save {
        background: linear-gradient(45deg, #00b894, #00cec9);
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 184, 148, 0.3);
    }

    .btn-save:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .btn-reset {
        background: #6c757d;
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .btn-reset:hover {
        background: #5a6268;
        transform: translateY(-1px);
    }

    .error-message {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group.has-error .form-input {
        border-color: #dc3545;
        background: #fff5f5;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .form-group.full-width {
            grid-column: span 1;
        }

        .settings-content {
            padding: 1.5rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-save,
        .btn-reset {
            width: 100%;
            justify-content: center;
        }
    }

    /* Animation pour le chargement */
    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .loading-spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endpush

@section('content')
<div class="settings-container fade-in">
    <div class="settings-header">
        <h2>
            <i class="fas fa-sliders-h"></i>
            Configuration générale
        </h2>
        <p>Configurez les paramètres de base de votre système RH</p>
    </div>

    <div class="settings-content">
        <div class="success-alert" id="successAlert">
            <i class="fas fa-check-circle"></i>
            <span>Paramètres mis à jour avec succès !</span>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" id="settingsForm">
            @csrf
            
            <div class="form-grid">
                <div class="form-group {{ $errors->has('start_time') ? 'has-error' : '' }}">
                    <label for="start_time" class="form-label">
                        <i class="fas fa-play-circle"></i>
                        Heure de début du travail
                    </label>
                    <div class="time-input-wrapper">
                        <input type="time" 
                               id="start_time" 
                               name="start_time" 
                               class="form-input" 
                               value="{{ old('start_time', $settings['start_time'] ?? '08:00') }}" 
                               required>
                    </div>
                    @error('start_time')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('end_time') ? 'has-error' : '' }}">
                    <label for="end_time" class="form-label">
                        <i class="fas fa-stop-circle"></i>
                        Heure de fin du travail
                    </label>
                    <div class="time-input-wrapper">
                        <input type="time" 
                               id="end_time" 
                               name="end_time" 
                               class="form-input" 
                               value="{{ old('end_time', $settings['end_time'] ?? '17:00') }}" 
                               required>
                    </div>
                    @error('end_time')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('max_delay') ? 'has-error' : '' }}">
                    <label for="max_delay" class="form-label">
                        <i class="fas fa-hourglass-half"></i>
                        Durée maximale de retard (minutes)
                    </label>
                    <input type="number" 
                           id="max_delay" 
                           name="max_delay" 
                           class="form-input" 
                           placeholder="Ex: 15" 
                           min="0" 
                           max="120" 
                           value="{{ old('max_delay', $settings['max_delay'] ?? '15') }}">
                    @error('max_delay')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('weekend_days') ? 'has-error' : '' }}">
                    <label for="weekend_days" class="form-label">
                        <i class="fas fa-calendar-week"></i>
                        Jours du week-end
                    </label>
                    <input type="text" 
                           id="weekend_days" 
                           name="weekend_days" 
                           class="form-input" 
                           placeholder="Ex: Samedi, Dimanche" 
                           value="{{ old('weekend_days', $settings['weekend_days'] ?? 'Samedi, Dimanche') }}">
                    @error('weekend_days')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group full-width {{ $errors->has('company_name') ? 'has-error' : '' }}">
                    <label for="company_name" class="form-label">
                        <i class="fas fa-building"></i>
                        Nom de l'entreprise
                    </label>
                    <input type="text" 
                           id="company_name" 
                           name="company_name" 
                           class="form-input" 
                           placeholder="Nom de votre entreprise" 
                           value="{{ old('company_name', $settings['company_name'] ?? '') }}"
                           required>
                    @error('company_name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group full-width {{ $errors->has('notification_email') ? 'has-error' : '' }}">
                    <label for="notification_email" class="form-label">
                        <i class="fas fa-envelope"></i>
                        Email de notification
                    </label>
                    <input type="email" 
                           id="notification_email" 
                           name="notification_email" 
                           class="form-input" 
                           placeholder="notifications@entreprise.com" 
                           value="{{ old('notification_email', $settings['notification_email'] ?? '') }}"
                           required>
                    @error('notification_email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i>
                    <span class="btn-text">Sauvegarder les paramètres</span>
                </button>
                <button type="reset" class="btn-reset">
                    <i class="fas fa-undo"></i>
                    Réinitialiser
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('settingsForm');
    const successAlert = document.getElementById('successAlert');
    
    // Afficher l'alerte de succès si elle existe dans la session
    @if(session('success'))
        successAlert.style.display = 'flex';
        setTimeout(() => {
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 300);
        }, 5000);
    @endif
    
    form.addEventListener('submit', function(e) {
        const saveBtn = form.querySelector('.btn-save');
        const btnText = saveBtn.querySelector('.btn-text');
        const btnIcon = saveBtn.querySelector('i');
        
        // Animation de chargement sur le bouton
        btnIcon.className = 'fas fa-spinner loading-spinner';
        btnText.textContent = 'Sauvegarde en cours...';
        saveBtn.disabled = true;
    });
    
    // Validation en temps réel des horaires
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    
    function validateTimes() {
        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;
        
        if (startTime && endTime) {
            if (startTime >= endTime) {
                endTimeInput.setCustomValidity('L\'heure de fin doit être après l\'heure de début');
                endTimeInput.parentElement.parentElement.classList.add('has-error');
            } else {
                endTimeInput.setCustomValidity('');
                endTimeInput.parentElement.parentElement.classList.remove('has-error');
            }
        }
    }
    
    startTimeInput.addEventListener('change', validateTimes);
    endTimeInput.addEventListener('change', validateTimes);
    
    // Animation des inputs au focus
    const inputs = form.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
            this.parentElement.style.transition = 'transform 0.2s ease';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
    
    // Validation du champ de retard
    const maxDelayInput = document.getElementById('max_delay');
    maxDelayInput.addEventListener('input', function() {
        const value = parseInt(this.value);
        if (value < 0) {
            this.value = 0;
        } else if (value > 120) {
            this.value = 120;
        }
    });
});
</script>
@endpush