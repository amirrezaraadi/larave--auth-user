{{--@extends('panel.layouts.main')--}}
@extends('Dashboard::master')
@section('main')
    <main dir="rtl">
        <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
            <x-panel.nav-bar href="{{ route('manager.users.create')  }}" value=" ایجاد کاربر " page=" کاربر">
                <x-slot:icon>
                    <x-icons.add-user/>
                </x-slot:icon>
            </x-panel.nav-bar>
            <div class="flex flex-col gap-10">
                <div
                    class="rounded-sm border border-stroke bg-white px-5 pb-2.5 pt-6 shadow-default dark:border-strokedark dark:bg-boxdark sm:px-7.5 xl:pb-1"
                >
                    <div class="max-w-full overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                            <tr class="bg-gray-2 text-left dark:bg-meta-4">
                                <th
                                    class="min-w-[220px] px-4 py-4 font-medium text-black dark:text-white xl:pl-11"
                                >
                                    کد کاربری
                                </th>
                                <th
                                    class="min-w-[150px] px-4 py-4 font-medium text-black dark:text-white"
                                >
                                    نام
                                </th>
                                <th
                                    class="min-w-[220px] px-4 py-4 font-medium text-black dark:text-white xl:pl-11"
                                >
                                    ایمیل
                                </th>
                                <th
                                    class="min-w-[150px] px-4 py-4 font-medium text-black dark:text-white"
                                >
                                    شماره موبایل
                                </th>
                                <th
                                    class="min-w-[220px] px-4 py-4 font-medium text-black dark:text-white xl:pl-11"
                                >
                                    کد ملی
                                </th>
                                <th
                                    class="min-w-[120px] px-4 py-4 font-medium text-black dark:text-white"
                                >
                                    وضعیت
                                </th>
                                <th class="px-4 py-4 font-medium text-black dark:text-white">
                                    عملیات
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td
                                        class="border-b border-[#eee] px-4 py-5 pl-9 dark:border-strokedark xl:pl-11"
                                    >
                                        <h5 class="font-medium text-black dark:text-white">{{ $user->username_code  }} </h5>
                                        <p class="text-sm">{{ $user->username  }}</p>
                                    </td>
                                    <td class="border-b border-[#eee] px-4 py-5 dark:border-strokedark">
                                        <p class="text-black dark:text-white">{{ $user->name  }}</p>
                                    </td>
                                    <td class="border-b border-[#eee] px-4 py-5 dark:border-strokedark">
                                        <p
                                            class="inline-flex rounded-full  bg-opacity-10 px-3 py-1 text-sm font-medium text-gray-100"
                                        >
                                            {{ $user->email  }}
                                        </p>
                                    </td>
                                    <td class="border-b border-[#eee] px-4 py-5 dark:border-strokedark">
                                        <p
                                            class="inline-flex rounded-full  bg-opacity-10 px-3 py-1 text-sm font-medium text-gray-100"
                                        >
                                            {{ $user->mobile  }}
                                        </p>
                                    </td>
                                    <td class="border-b border-[#eee] px-4 py-5 dark:border-strokedark">
                                        <p
                                            class="inline-flex rounded-full  bg-opacity-10 px-3 py-1 text-sm font-medium text-gray-100"
                                        >
                                            {{ $user->national_code  }}
                                        </p>
                                    </td>
                                    <td class="border-b border-[#eee] px-4 py-5 dark:border-strokedark">
{{--                                        <p class="{{ \CNT\User\Enums\UserStatus::from($user->status)->colorClass() }}--}}
{{--                                        inline-flex rounded-full bg-opacity-10 px-3 py-1 text-sm font-medium text-gray-100">--}}
{{--                                            {{ \CNT\User\Enums\UserStatus::fromValue($user->status)?->name() }}--}}
{{--                                        </p>--}}
                                        <p class="{{ $user->status->colorClass() }}">
                                            {{ $user->status->name() }}
                                        </p>
                                    </td>
                                    <td class="border-b border-[#eee] px-4 py-5 dark:border-strokedark">
                                        <div class="flex items-center space-x-3.5">
                                            <x-panel.form-edit href="manager.users.edit" :id="$user->id"/>
                                            <x-panel.form-delete href="manager.users.destroy" :id="$user->id"/>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
