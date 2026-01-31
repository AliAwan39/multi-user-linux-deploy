<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7x1 mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 content-center dark:text-gray-100">
                    {{-- {{ __("You're logged in As a Admin!") }} --}}
                    <div class="flex flex-col ">
                        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
                          <div class="inline-block  min-w-full py-2 sm:px-6 lg:px-8">
                            <div class="overflow-hidden">
                              <table
                                class="min-w-full text-left text-sm font-light text-surface dark:text-white">
                                <thead
                                  class="border-b border-neutral-200 font-medium dark:border-white/10">
                                  <tr>
                                    {{-- <th scope="col" class="px-6 py-4">Sr.No</th> --}}
                                    <th scope="col" class="px-6 py-4">Name</th>
                                    <th scope="col" class="px-6 py-4">Email</th>
                                    <th scope="col" class="px-6 py-4">Role</th>
                                    <th scope="col" class="px-6 py-4">Status</th>
                                  </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                  <tr
                                    class="border-b border-neutral-200 transition duration-300 ease-in-out hover:bg-neutral-100 dark:border-white/10 dark:hover:bg-neutral-600">
                                    {{-- <td class="whitespace-nowrap px-6 py-4 font-medium">{{$counter}}</td> --}}
                                    <td class="whitespace-nowrap px-6 py-4">{{$user->name}}</td>
                                    <td class="whitespace-nowrap px-6 py-4">{{$user->email}}</td>
                                    <td class="whitespace-nowrap px-6 py-4">@if ($user->role == '1' ) Admin  @endif  @if ($user->role == '0' ) User @endif @if ($user->role == '2' ) Vendor @endif </td>
                                    <td class="whitespace-nowrap px-6 py-4">{{($user->status == '1') ? 'Active' : 'Inactive' }}</td>
                                  </tr>
                                    
                                    @endforeach
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>