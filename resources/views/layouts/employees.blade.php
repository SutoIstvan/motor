{{-- Блок «Munkatársaink» (Наши сотрудники). Используется на главной и на странице контактов. --}}
@if (isset($employees) && $employees->isNotEmpty())
<section class="employees_section">
    <div class="container">
        <div class="employees_heading" data-aos="fade-up">
            <h6>Csapatunk</h6>
            <h2>Munkatársaink</h2>
        </div>

        <div class="employees_grid" data-aos="fade-up">
            @foreach ($employees as $employee)
                <div class="employees_item">
                    <div class="employee_card">
                        <div class="employee_photo">
                            <img src="{{ $employee->photo ? asset($employee->photo) : asset('default.png') }}"
                                alt="{{ $employee->name }}" loading="lazy">
                        </div>
                        <div class="employee_name">{{ $employee->name }}</div>
                        @if ($employee->position)
                            <div class="employee_position">{{ $employee->position }}</div>
                        @endif
                        @if ($employee->phone || $employee->email)
                            <div class="employee_contacts">
                                @if ($employee->phone)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $employee->phone) }}">
                                        <i class="fa-solid fa-phone"></i> {{ $employee->phone }}
                                    </a>
                                @endif
                                @if ($employee->email)
                                    <a href="mailto:{{ $employee->email }}">
                                        <i class="fa-solid fa-envelope mt-2"></i> {{ $employee->email }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .employees_section {
        position: relative;
        background-color: #fff;
        padding: 60px 0;
    }
    .employees_section .employees_heading {
        text-align: center;
        margin-bottom: 40px;
    }
    .employees_section .employees_heading h6 {
        letter-spacing: 2.8px;
        margin-bottom: 12px;
    }
    .employees_section .employees_grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(270px, 100%), 320px));
        justify-content: center;
        gap: 30px;
    }
    .employees_section .employees_item {
        min-width: 0;
    }
    .employees_section .employee_card {
        height: 100%;
        box-sizing: border-box;
        background-image: linear-gradient(155deg, var(--e-global-color-light-grayish-cyan) 0%, var(--e-global-color-pale-orange) 100%);
        border-radius: 15px;
        padding: 30px 20px 25px;
        text-align: center;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }
    .employees_section .employee_card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    .employees_section .employee_photo {
        width: 220px;
        max-width: 100%;
        aspect-ratio: 1 / 1;
        height: auto;
        margin: 0 auto 20px;
        border-radius: 50%;
        overflow: hidden;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    .employees_section .employee_photo img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }
    .employees_section .employee_name {
        font-family: 'Jost', sans-serif;
        font-size: 22px;
        line-height: 26px;
        font-weight: 600;
        color: var(--e-global-color-primary);
    }
    .employees_section .employee_position {
        margin-top: 6px;
        font-size: 22px;
        line-height: 20px;
        color: #d74949;
    }
    .employees_section .employee_contacts {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid #e3e3e3;
        font-size: 16px;
        line-height: 22px;
    }
    .employees_section .employee_contacts a {
        display: block;
        color: var(--e-global-color-text);
        text-decoration: none;
        word-break: break-word;
    }
    .employees_section .employee_contacts a:hover {
        color: #d74949;
    }
    .employees_section .employee_contacts i {
        color: #d74949;
        margin-right: 4px;
    }
</style>
@endif
