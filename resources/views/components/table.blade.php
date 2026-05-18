<div class="overflow-x-auto rounded-lg border border-border">
    <table class="w-full text-left text-sm text-gray-600">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-border">
            {{ $header ?? '' }}
        </thead>
        <tbody class="divide-y divide-border bg-white">
            {{ $slot }}
        </tbody>
    </table>
</div>
