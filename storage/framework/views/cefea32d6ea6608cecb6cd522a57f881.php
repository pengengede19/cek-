<html>
    <head>
        <title> Fashion 99  </title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/Icon?family=Materials+Icons">
    </head>
    <body class="p-2">
        <h1 class="text-2xl font-bold mb-5"> Tabel Produk Fashion99</h1>
        <button onclick="toggle_modal()" class="bg-green-500 text-white px-4 py-2 rounded-2xl"> + Tambah Item</button>

        <table class="table-auto w-full mt-5">
            <thead>
                <tr class="bg-gray-300">
                    <th class="border p-2">Nama Barang</th>
                    <th class="border p-2">Harga</th>
                    <th class="border p-2">Stok</th>
                    <th class="border p-2">Deskripsi</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>    
            <tbody>
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="border p-2"><?php echo e($p->nama_barang); ?></td>
                    <td class="border p-2">Rp. <?php echo e(number_format($p->harga,0,',','.')); ?></td>
                    <td class="border p-2"><?php echo e($p->stok); ?></td>
                    <td class="border p-2"><?php echo e($p->deskripsi); ?></td>
                    <td class="border p-2 text-center">
                        <div class="flex  items-center justify-center gap-4">
                            <button onclick="toggle_edit()" class="text-green-500 font-medium">
                            <!-- $p  nya gabisa(-->
                                <span class="materials-icons"> Edit</span>
                            </button>
                            <button onclick="if(confirm('yakin ingin hapus ini?')) {document.getElementById('form-delete <?php echo e($p->id); ?>').submit();} " class="text-red-500 font-medium">
                                <span class="materials-icons"> Delete</span> 
                            </button>
                            <form id="form-delete<?php echo e($p); ?>" action="<?php echo e(route ('products.destroy', $p->id)); ?>" method="post" class="hidden">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                            </form>
                        </div>
                    </td>
                </tr>
                
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <!-- modal tambah -->
        <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-5">Tambah item Baru</h2>
                <form action="<?php echo e(route('products.store')); ?>" method="post">
                    <?php echo csrf_field(); ?> 
                    <label for="nama_barang" class="text-sm"> Nama Barang </label>
                    <input type="text" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>

                    <label for="harga" class="text-sm">Harga </label>
                    <input type="number" name="harga" class="w-full border p-2 mb-3 rounded" required>

                    <label for="stok" class="text-sm"> Stok </label>
                    <input type="number" name="stok" class="w-full border p-2 mb-3 rounded" required>

                    <textarea name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>

                    <div class="flex justify-end  gap-3 mt-2">
                        <button type="button" onclick="toggle_modal()" class="text-gray-300">Batal</button>
                        <button type="submit" class="bg-red-400 text-white px-4 py-2 rounded-2xl">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- modal edit -->        
        <div id="modal-edit-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-5">Edit Item </h2>
                <form id="form-edit" method="post">
                    <?php echo csrf_field(); ?> 
                    <?php echo method_field('PUT'); ?>
                    <label for="nama_barang" class="text-sm"> Nama Barang </label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>

                    <label for="harga" class="text-sm">Harga </label>
                    <input type="number" id="edit_harga" name="harga" class="w-full border p-2 mb-3 rounded" required>

                    <label for="stok" class="text-sm"> Stok </label>
                    <input type="number" id="edit_stok" name="stok" class="w-full border p-2 mb-3 rounded" required>

                    <textarea name="deskripsi" id="edit_deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>

                    <div class="flex justify-end  gap-3 mt-2">
                        <button type="button" onclick="document.getElementById('modal-edit-item').classList.replace('flex','hidden')" class="text-gray-300">Batal</button>
                        <button type="submit" class="bg-blue-400 text-white px-4 py-2 rounded-2xl">Update</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            function toggle_modal(){
                const modal=document.getElementById('modal-tambah-item');
                modal.classList.toggle('hidden');
                modal.classList.toggle('flex');
            }
            function toggle_edit(item){
                const modal=document.getElementById('modal-edit-item');
                //mengatur route pada action form secara dinamis
                document.getElementById('form-edit').action ='/products/'+ item.id;
                //mengisi value input form dengan data item yang dipilih
                document.getElementById('edit_nama_barang').value = item.nama_barang;
                document.getElementById('edit_nama_harga').value = item.harga;
                document.getElementById('edit_nama_stok').value = item.stok;
                document.getElementById('edit_nama_deskripsi').value = item.deskripsi;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            
            }
        </script>
    </body>
</html><?php /**PATH C:\laragon\www\FASHION99\resources\views/products/index.blade.php ENDPATH**/ ?>