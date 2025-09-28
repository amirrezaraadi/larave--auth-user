@php use CNT\RoleAndPermission\Models\Role; @endphp
@extends('Dashboard::master')

@section('main')
    <main class="w-full">
        <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
            <x-panel.nav-bar href="{{ route('manager.users.index')  }}" value="کاربران" page=" کاربر">
                <x-slot:icon>
                    <x-icons.user></x-icons.user>
                </x-slot:icon>
            </x-panel.nav-bar>
            <div class="w-full">
                <div
                    class="w-full rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark"
                >
                    <div
                        class="w-full border-b border-stroke px-6.5 py-4 dark:border-strokedark"
                    >
                        <h3 class="font-medium text-black dark:text-white">
                            ویرایش کاربر
                            <span class="text-inherit">{{ $user->name  }}</span>
                        </h3>
                    </div>
                    <form action="{{ route('manager.users.update' , $user->id)  }}" method="post">
                        @csrf
                        @method('put')
                        <div class="p-6.5">
                            <div class="mb-4.5 flex flex-col gap-6 xl:flex-row">
                                <x-panel.form-text
                                    name="name"
                                    placeholder="علیزاده"
                                    type="text"
                                    label="نام و نام خانوادگی"
                                    value="{{ $user->name  }}"
                                />

                                <x-panel.form-text
                                    name="email"
                                    placeholder="mohammad@yahoo.com"
                                    type="email"
                                    label="ایمیل"
                                    value="{{ $user->email  }}"
                                ></x-panel.form-text>
                                <x-panel.form-select label="استاتوس" name="status">
                                    <option value="">وضعیت</option>
                                    @foreach(\CNT\User\Enums\UserStatus::cases() as $status)
                                        <option value="{{ $status }}" {{ old('status') === $status ? 'selected' : '' }}>
                                            {{ $status->name()  }}
                                        </option>
                                    @endforeach
                                </x-panel.form-select>

                                <x-panel.form-select label="نقش" name="role">
                                    <option value="">نقش</option>
                                    @foreach(Role::query()->select(['id' , 'name'])->get() as $item)
                                        <option
                                            value="{{ $item->name }}" {{ old('role') === $item->name ? 'selected' : '' }}>
                                            {{ $item->name  }}
                                        </option>
                                    @endforeach
                                </x-panel.form-select>
                            </div>

                            <div class="mb-4.5 flex flex-col gap-6 xl:flex-row">
                                <x-panel.form-text name="mobile" placeholder=" 0911111111111" type="text"
                                                   label=" شماره موبایل  " value="{{ $user->mobile  }}">
                                </x-panel.form-text>
                                <x-panel.form-text name="national_code" placeholder="123456789" type="text"
                                                   label="کد ملی" value="{{ $user->national_code  }}">
                                </x-panel.form-text>
                                <x-panel.form-text name="password" placeholder="*******" type="password"
                                                   label="پشورد " value="{{ $user->password  }}">
                                </x-panel.form-text>
                            </div>
                            <x-panel.form-button name="ویرایش کاربر">
                            </x-panel.form-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
