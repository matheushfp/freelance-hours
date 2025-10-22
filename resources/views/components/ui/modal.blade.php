<div x-data="{ showModal: @entangle('modal') }" x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto">
    <div
        class="fixed inset-0 bg-opacity-50 backdrop-blur-sm z-40"
        wire:click="$set('modal', false)"
    ></div>

    <div class="flex min-h-screen items-center justify-center">
        <dialog x-ref="modal"
                class="relative rounded-lg w-full max-w-md my-8 mx-4 bg-[#181826] shadow-lg text-white
                border-[#1E1E2C] border p-8 flex flex-col gap-6 z-50">
            <div>
                <button
                    class="bg-[#1E1E2C] hover:bg-[#313145] transition duration-300 ease-in-out p-[8px] rounded-md"
                    wire:click="$set('modal', false)"
                >
                    <x-ui.icons.x class="w-[32px] h-[32px] text-white" />
                </button>
            </div>
            <div class="flex flex-col gap-6">
                {{ $slot }}
            </div>
        </dialog>
    </div>
</div>
