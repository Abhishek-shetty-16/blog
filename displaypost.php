<?php
include "db.php";
include "allheader.php";

$sql = "SELECT p.*, 
               IFNULL(c.name, 'No Category') AS category_name, 
               IFNULL(u.name, 'No Author') AS author_name 
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.author_id = u.id
        ORDER BY p.id DESC";

$result = $conn->query($sql);
?>

<div class="container mt-4">
    <h2>All Blog Posts</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($post = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $post['id'] ?></td>
                        <td><?= htmlspecialchars($post['title']) ?></td>
                        <td><?= htmlspecialchars(substr($post['content'], 0, 80)) ?>...</td>
                        <td>
                            <?php if (!empty($post['image']) && file_exists("uploads/" . $post['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($post['image']) ?>" alt="Image" width="100" height="70" style="object-fit:cover;">
                            <?php else: ?>
                                <span class="text-muted">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($post['category_name']) ?></td>
                        <td><?= htmlspecialchars($post['author_name']) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($post['created_at'])) ?></td>
                        <td>
                            <a href="updatepost.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="deletepost.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?');">Delete</a>
                            <a href="insertcomment.php?post_id=<?= $post['id'] ?>" class="btn btn-sm btn-secondary">Comments</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No posts found.</div>
    <?php endif; ?>
</div>
