<div>
    <div class="my-5">
        <h3 class="text-2xl font-bold">Trending Posts</h3>
        <div class="w-12 h-1 bg-primary my-3"></div>
    </div>

    <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500  mt-5 shadow-lg">
            <thead class="text-xs  uppercase bg-primary text-white ">
                <tr>
                    <th class="px-6 py-3" scope="col">
                        No
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Image
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Category name
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Title
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Description
                    </th>
                    <th class="px-6 py-3" scope="col">
                        View
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($this->trendingPosts() as $item)
                    <tr class="bg-white border-b ">
                        <th class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap " scope="row">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-6 py-4">
                            <img class="w-44" src="{{ asset('storage/' . $item->posts_image_path) }}"
                                 alt="posts image">
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->blog_category->category_name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->title }}
                        </td>
                        <td class="px-6 py-4">
                            {{ strip_tags($item->description) }}
                        </td>
                        <td class="px-6 py-4 flex items-center pt-14">
                            {{ $item->view }}
                        </td>
                    </tr>
                @empty
                    <tr class="bg-white border-b ">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap text-lg text-center text-sm"
                            scope="row" colspan="3">
                            There is no posts data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $this->trendingPosts()->links(data: ['scrollTo' => false]) }}
    </div>

</div>
