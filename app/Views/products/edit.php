<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
	<div class="col-12 col-lg-8">
		<div class="card p-4">
			<h2 class="mb-3">Edit Product</h2>
			<?php if (session('errors')): ?>
				<div class="alert alert-danger">
					<ul class="mb-0">
						<?php foreach(session('errors') as $e): ?>
							<li><?= esc($e) ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<form method="post" action="<?= site_url('products/' . $product['id']) ?>" enctype="multipart/form-data" class="row g-3">
				<?= csrf_field() ?>
				<input type="hidden" name="_method" value="PUT" />
				<div class="col-12">
					<label class="form-label">Name</label>
					<input type="text" name="name" value="<?= old('name', $product['name']) ?>" required class="form-control" />
				</div>
				<div class="col-12">
					<label class="form-label">Description</label>
					<textarea name="description" rows="4" class="form-control"><?= old('description', $product['description']) ?></textarea>
				</div>
				<div class="col-12 col-md-6">
					<label class="form-label">Price (USD)</label>
					<input type="number" step="0.01" name="price" value="<?= old('price', $product['price']) ?>" required class="form-control" />
				</div>
				<div class="col-12 col-md-6">
					<label class="form-label">Image (JPG/PNG, optional)</label>
					<input type="file" name="image_file" accept="image/*" class="form-control" />
					<?php if (!empty($product['image'])): ?>
						<small class="text-muted">Current: <a href="<?= esc($product['image']) ?>" target="_blank">view</a></small>
					<?php endif; ?>
				</div>
				<div class="col-12 d-flex gap-2">
					<button type="submit" class="btn btn-primary">Update</button>
					<a href="<?= site_url('products') ?>" class="btn btn-outline-secondary">Cancel</a>
				</div>
			</form>
		</div>
	</div>
</div>
<?= $this->endSection() ?>




