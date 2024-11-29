<div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
    <section class="flex items-center font-poppins dark:bg-gray-800 ">
        <div
            class="justify-center flex-1 max-w-6xl min-h-[50vh] px-4 py-4 mx-auto bg-white border rounded-md dark:border-gray-900 dark:bg-gray-900 md:py-10 md:px-10">
            <h1 class="text-3xl font-semibold tracking-wide text-red-500 dark:text-gray-300">
                Order Unpaid!
            </h1>
            <p class="mt-4 text-gray-700">We received your initial order request and we noticed that you did not pay for
                it. <span class="font-bold">ARE YOU FACING ANY PROBLEM?</span></p>
            <p class="mt-4 text-gray-700">Feel free to contact us for any queries or concern; email us at
                <a href="mailto:care@professionalwriter.co.uk"
                    class="text-base leading-relaxed text-primary">care@professionalwriter.co.uk</a>
            </p>
            @if ($order_id != null)
                <p class="mt-4 font-bold text-gray-700 uppercase">Your ORDER ID: {{ $order_id }}</p>
            @endif
        </div>
    </section>
</div>
