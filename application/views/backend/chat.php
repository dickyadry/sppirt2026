<style>
	.bg-grey {
		background-color: #fff;
	}

	.chat-bubble {
		padding: 0.5rem;
		border-radius: 0.375rem;
		color: #181c32;
		max-width: 80%;
		min-width: 100px;
	}

	.chat-bubble.sender {
		margin-left: auto;
		background-color: #bdffeb;
	}

	.chat-bubble.receiver {
		background-color: #ddd;
	}

	.chat-loader {
		position: absolute;
		top: 0;
		bottom: 0;
		left: 0;
		right: 0;
		display: flex;
	}

	.chat-badge {
		position: absolute;
		top: 0;
		left: 0;
		border-radius: 9999px;
		background-color: #10ca93;
		width: 16px;
		height: 16px;
	}
</style>
<div class="row">
	<div class="col-4 mb-2">
		<div class="card">
			<div class="card-body pr-1">
				<div data-list-chat>
					<div class="input-group mb-4 pr-4">
						<div class="input-group-prepend">
							<button class="btn btn-block btn-primary" data-new-chat-btn><i class="fa fa-plus"></i></button>
						</div>
						<input type="search" class="form-control" placeholder="Ketik untuk mencari" data-search-list>
					</div>
					<div class="form-group pr-4">
					</div>
					<div class="list-unstyled pr-4" style="height: 500px; overflow-y: auto" data-list-chat-list></div>
				</div>
				<div class="d-none" data-start-chat>
					<div class="input-group mb-4 pr-4">
						<div class="input-group-prepend">
							<button class="btn btn-secondary" data-cancel-new-chat-btn><i class="fa fa-arrow-left"></i></button>
						</div>
						<input type="search" class="form-control" placeholder="Mulai chat baru" data-search>
					</div>
					<ul class="list-unstyled pr-4" style="height: 500px; overflow-y: auto" data-start-chat-list>
						<div class="container">
							<div class="row">
								<div class="col-2"></div>
								<div class="col-4">
									<h5 class="text-truncate">Lorem ipsum dolor sit amet</h5>
									<p class="text-truncate">Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti velit, fugit deserunt consectetur harum non tempora qui numquam asperiores laboriosam.</p>
								</div>
							</div>
						</div>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="col-8">
		<div class="card">
			<div class="card-body d-flex flex-column" style="position: relative; height: 500px;" data-chat-wrapper>
				<div class="chat-loader align-items-center justify-content-center d-none" data-chat-loader>
					<div class="spinner-border" role="status"></div>
				</div>
				<div class="media pb-2 border-bottom d-none" data-receiver-info>
					<img src="" class="rounded-circle mr-3" style="width: 2.5rem; height: 2.5rem; objext-fit: cover;" alt="User picture">
					<div class="media-body my-auto">
						<h5 class="mb-0" data-receiver-name></h5>
					</div>
				</div>
				<div class="px-2 my-2 d-none" style="height: 500px; overflow-y: auto" data-chat-area></div>
				<form class="d-none" onsubmit="return false" data-message-form>
					<div class="form-group d-flex mt-auto" style="gap: 0.5rem">
						<input type="text" class="form-control">
						<button class="btn btn-icon btn-primary">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
								<path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
							</svg>
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script>
	var selectedRoomId = null;
	var listPage = 1;
	var newPage = 1;
	var newChatSearch = "";
	var listChatSearch = "";
	var loadInterval = null;
	var loadedChats = [];
	var loadedChatDate = [];
	var placeholder = "<?php echo base_url("assets/backend/public/images/avatar/no_avatar.png") ?>";

	function scrollToBottom() { document.querySelector("[data-chat-area]").scrollTo(0, document.querySelector("[data-chat-area]").scrollHeight); }

	function buildChatBubble(message, messageDate, isSender) {
		var wrapper = document.createElement("div");
		wrapper.classList.add("d-flex", "mb-4");

		var bubble = document.createElement("div");
		bubble.classList.add("chat-bubble", isSender ? "sender" : "receiver");

		var messageText = document.createElement("p");
		messageText.classList.add("mb-2");
		messageText.innerText = message;

		var messageTime = document.createElement("small");
		messageTime.classList.add("font-weight-bold", "float-right");
		messageTime.innerText = Intl.DateTimeFormat("id-ID", { timeStyle: "short" }).format(new Date(messageDate));

		bubble.append(messageText, messageTime);
		wrapper.append(bubble);

		return wrapper;
	}

	function loadChatRoom(showLoader = true, shouldScroll = true) {
		$.ajax({
			url: "<?php echo base_url("backend/chat/") ?>" + selectedRoomId,
			type: "GET",
			dataType: 'json',
			beforeSend: function() {
				if (showLoader) $("[data-chat-loader]").removeClass("d-none");
				if (loadedChats.length < 1) $("[data-chat-area] > *").remove();
				$(`[data-chat="${selectedRoomId}"] .chat-badge`).remove();
			},
			success: function(response) {
				$("[data-chat-loader]").addClass("d-none");
				if (response.status == true) {
					$("[data-chat-wrapper] > *").not("[data-chat-loader]").removeClass("d-none");

					var userId = "<?php echo $this->session->userdata("userData")["id"] ?>";

					var isSender = response.data.room.id_user_penerima == userId;
					$("[data-receiver-name]").text(isSender ? `${response.data.room.nama_pengirim} (${response.data.room.nib_pengirim})` : `${response.data.room.nama_penerima} (${response.data.room.nib_penerima})`);
					$("[data-receiver-info] img").attr("src", isSender ? response.data.room.picture_pengirim : response.data.room.picture_penerima);
					$("[data-receiver-info] img").on("error", function() { this.src = placeholder });
					
					response.data.chats.forEach((chat) => {
						if (loadedChats.includes(chat.id_chat_detail)) return;

						var formatDate = getRelativeTime(new Date(chat.tanggal_pesan));
						if (loadedChatDate.includes(formatDate) == false) {
							var messageDateHistory = document.createElement("div");
							messageDateHistory.classList.add("d-flex", "justify-content-center", "mb-4");

							var badge = document.createElement("div");
							badge.classList.add("px-2", "py-1", "rounded", "bg-secondary", "text-white", "text-uppercase");

							badge.innerText = formatDate;

							messageDateHistory.append(badge);
							loadedChatDate.push(formatDate);
							$("[data-chat-area]").append(messageDateHistory);
						}
						
						loadedChats.push(chat.id_chat_detail);

						var chat = buildChatBubble(chat.pesan, chat.tanggal_pesan, chat.id_user == userId);
						$("[data-chat-area]").append(chat);

					});
					
					if (shouldScroll) scrollToBottom();
				}
			},
			error: function(error) {
				$("[data-chat-loader]").addClass("d-none");
				console.error(error);
			}
		})
	}

	function loadNewChat(search = "") {
		$.ajax({
			url: "<?php echo base_url("backend/chat/new-chat") ?>",
			type: "GET",
			data: { q: search, page: newPage },
			dataType: "json",
			beforeSend: function() {
				var loader = `<li class='d-flex justify-content-center'><div class="spinner-border" role="status" data-new-chat-loader></div></li>`;
				$("[data-start-chat-list]").append(loader);
			},
			success: function(response) {
				$("[data-new-chat-loader]").remove();
				if (response.status == true) {
					if (response.data.length < 1) newPage -= 1;
					response.data.forEach((user) => {
						var wrapper = document.createElement("li")
						wrapper.classList.add("media", "mb-4", "pb-2", "border-bottom");
						wrapper.style.position = "relative";
						wrapper.style.cursor = "pointer";
						wrapper.dataset.newChat = user.id_user;
						wrapper.addEventListener("click", (e) => {
							e.stopPropagation();
							createChatRoom(user.id_user)
						});

						var img = document.createElement("img");
						img.src = user.picture;
						img.onerror = function() { this.src = placeholder; }

						img.classList.add("rounded-circle", "mr-3");
						img.style.width = "4rem";
						img.style.height = "4rem";
						img.style.objectFit = "cover";

						var mediaBody = document.createElement("div");
						mediaBody.classList.add("d-block", "media-body", "my-auto");

						var text = document.createElement("h5");
						text.classList.add("mt-0", "mb-1");
						text.innerText = user.nama;

						mediaBody.append(text);
						wrapper.append(img, mediaBody);

						$("[data-start-chat-list]").append(wrapper);
					})
				}
			},
			error: function() {
				$("[data-new-chat-loader]").remove();
			}
		})
	}

	function loadChatHistory(search = "") {
		$.ajax({
			url: "<?php echo base_url("backend/chat/load-chat-history") ?>",
			type: "GET",
			data: { q: search, page: listPage },
			dataType: "json",
			beforeSend: function() {
				$("[data-list-chat-list] > *").remove();
				$("[data-chat-area] > *").remove();
				
				var loader = `<li class='d-flex justify-content-center'><div class="spinner-border" role="status" data-list-chat-loader></div></li>`;
				$("[data-list-chat-list]").append(loader);
			},
			success: function(response) {
				$("[data-list-chat-loader]").remove();
				if (response.status == true) {
					if (response.data.length < 1) listPage -= 1;

					var userId = "<?php echo $this->session->userdata("userData")["id"] ?>";
					response.data.forEach((room) => {
						var wrapper = document.createElement("div");
						wrapper.classList.add("container", "px-0", "py-2", "m-0", "border-bottom");
						wrapper.style.position = "relative";
						wrapper.style.cursor = "pointer";
						wrapper.dataset.chat = room.id_chat;

						var row = document.createElement("div");
						row.classList.add("row");

						var imageCol = document.createElement("div");
						imageCol.classList.add("col-4");

						var img = document.createElement("img");
						img.src = room.id_user_pengirim == userId ? room.picture_penerima : room.picture_pengirim;
						img.onerror = function() { this.src = placeholder; };

						img.classList.add("rounded-circle");
						img.style.width = "100%";
						img.style.height = "auto";
						img.style.objectFit = "cover";

						imageCol.append(img);

						var textCol = document.createElement("div");
						textCol.classList.add("col-8");

						var headerWrapper = document.createElement("div");
						headerWrapper.classList.add("container", "p-0", "mt-1");

						var headerRow = document.createElement("div");
						headerRow.classList.add("row");

						var receiverNameWrapper = document.createElement("div");
						receiverNameWrapper.classList.add("col-10");

						var receiverName = document.createElement("h5");
						receiverName.classList.add("text-truncate");
						receiverName.innerText = room.id_user_pengirim == userId ? room.nama_penerima : room.nama_pengirim;

						receiverNameWrapper.append(receiverName);

						var actionBtnWrapper = document.createElement("div");
						actionBtnWrapper.classList.add("col-2");
						actionBtnWrapper.innerHTML = `
							<div class="btn-group">
								<button class="btn btn-default dropdown-toggle p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="fa fa-ellipsis-v"> </i>
								</button>
								<div class="dropdown-menu dropdown-menu-right">
									<button class="dropdown-item" type="button" style="text-align: right;" onclick="event.stopPropagation(); return deleteChat('${room.id_chat}')">
										<a href="#" type="button" title="Sembunyikan "><i class="fa fa-trash"> </i> Sembunyikan</a>
									</button>
								</div>
							</div>
						`;

						headerRow.append(receiverNameWrapper, actionBtnWrapper);
						headerWrapper.append(headerRow);

						var lastChat = document.createElement("p");
						lastChat.classList.add("text-truncate");
						lastChat.innerText = room.chat_terakhir;

						textCol.append(headerWrapper, lastChat);
						row.append(imageCol, textCol);
						wrapper.append(row);

						if (room.is_read == userId) {
							var badge = document.createElement("div");
							badge.classList.add("chat-badge");

							wrapper.append(badge);
						}
	
						$("[data-list-chat-list]").append(wrapper);
					})
				}
			},
			error: function() {
				$("[data-list-chat-loader]").remove();
			}
		})
	}

	function sendMessage(message) {
		var chat;
		$.ajax({
			url: "<?php echo base_url("backend/chat/send") ?>",
			type: "POST",
			data: { message: message, id_chat: selectedRoomId },
			dataType: 'json',
			beforeSend: function() {
				chat = buildChatBubble(message, new Date(), true);
				var formatDate = getRelativeTime(new Date());
				if (loadedChatDate.includes(formatDate) == false) {
					var messageDateHistory = document.createElement("div");
					messageDateHistory.classList.add("d-flex", "justify-content-center", "mb-4");

					var badge = document.createElement("div");
					badge.classList.add("px-2", "py-1", "rounded", "bg-secondary", "text-white", "text-uppercase");

					badge.innerText = formatDate;

					messageDateHistory.append(badge);
					loadedChatDate.push(formatDate);
					$("[data-chat-area]").append(messageDateHistory);
				}
				
				$("[data-chat-area]").append(chat);
				$("[data-message-form]").trigger("reset");
				scrollToBottom();
			},
			success: function(response) {
				if (response.status == true) {
					$(`[data-chat='${selectedRoomId}'] p`).text(message);
					loadedChats.push(String(response.id_chat_detail));
					return;
				}
				
				var info = `<i class="fa fa-info-circle text-danger"></i>`
				$(chat).find(".chat-bubble").append(info);
			},
			error: function(error) {
				console.error(error);
			}
		})
	}

	function createChatRoom(receiver) {
		$.ajax({
			url: "<?php echo base_url("backend/chat/create-chat") ?>",
			type: "POST",
			dataType: "json",
			data: { receiver: receiver },
			beforeSend: function() {
				$("[data-chat-area] > *").remove();
			},
			success: function(response) {
				if (response.status == true) {
					selectedRoomId = response.data.room.id_chat;
					loadChatRoom();
					
					var isCreated = $(`[data-chat="${response.data.room.id_chat}"]`);
					if (isCreated.length < 1) {
						var wrapper = document.createElement("li")
						wrapper.classList.add("media", "mb-4", "pb-2", "border-bottom");
						wrapper.style.position = "relative";
						wrapper.style.cursor = "pointer";
	
						var img = document.createElement("img");
						img.src = response.data.room.picture_penerima;
						img.onerror = function() { this.src = placeholder; };
						img.classList.add("rounded-circle", "mr-3");
						img.style.width = "4rem";
						img.style.height = "4rem";
						img.style.objectFit = "cover";
	
						var mediaBody = document.createElement("div");
						mediaBody.classList.add("d-block", "media-body", "my-auto");
	
						var receiverName = document.createElement("h5");
						receiverName.classList.add("mt-0", "mb-1");
						receiverName.innerText = response.data.room.nama_penerima;
	
						var lastChat = document.createElement("p");
						lastChat.classList.add("mb-1");
	
						var lastChatDate = document.createElement("small");
						lastChatDate.classList.add("text-muted", "float-right");
						lastChatDate.innerText = "<?php echo date("d/m/Y") ?>";
	
						mediaBody.append(receiverName, lastChat, lastChatDate);
						wrapper.append(img, mediaBody);
	
						$("[data-list-chat-list]").prepend(wrapper);
					}

					$("[data-cancel-new-chat-btn]").click();
				}
			},
			error: function(error) {
				console.error(error);
			}
		})
	}

	function deleteChat(idChat) {
		$.ajax({
			url: "<?php echo base_url("backend/chat/delete-chat-history/") ?>" + idChat,
			type: "GET",
			dataType: "json",
			success: function(response) {
				loadChatHistory();
			}
		})
	}

	function getRelativeTime(timestamp) {
		const DAY_MILLISECONDS = 1000 * 60 * 60 * 24;

		const rtf = new Intl.RelativeTimeFormat('id-ID', {
			numeric: 'auto',
			style: "long",
		});

		const daysDifference = Math.round(
			(timestamp - new Date().getTime()) / DAY_MILLISECONDS,
		);

		if (daysDifference < -2) return new Intl.DateTimeFormat("id-ID", { dateStle: "short" }).format(timestamp);
		return rtf.format(daysDifference, 'day');
	}

	$(document).ready(function() {
		loadChatHistory();

		$(document).on("click", "[data-chat]", function() {
			selectedRoomId = $(this).data("chat");
			loadedChats = [];
			loadedChatDate = [];
			loadChatRoom();
		});

		$("[data-message-form]").on("submit", function() {
			var message = $("[data-message-form] input").val();
			sendMessage(message);
		});

		$("[data-new-chat-btn]").on("click", function() {
			loadNewChat();
		});

		$("[data-cancel-new-chat-btn]").on("click", function() {
			loadChatHistory();
		});

		var debounce = null;
		$("[data-search]").on("input", function() {
			clearTimeout(debounce);
			var value = $(this).val();
			newPage = 1;
			newChatSearch = value;
			debounce = setTimeout(function(){
				$("[data-start-chat-list] > *").remove();
				loadNewChat(value);
			}, 500);
		});

		$("[data-search-list]").on("input", function() {
			clearTimeout(debounce);
			var value = $(this).val();
			listPage = 1;
			listChatSearch = value;
			debounce = setTimeout(function(){
				$("[data-list-chat-list] > *").remove();
				loadChatHistory(value);
			}, 500);
		});

		$("[data-new-chat-btn],[data-cancel-new-chat-btn]").on("click", function() {
			newPage = 1;
			listPage = 1;
			newChatSearch = "";
			listChatSearch = "";

			$("[data-search]").val("");
			$("[data-search-list]").val("");
			
			$("[data-start-chat-list] > *").remove();
			$("[data-list-chat-list] > *").remove();
			
			$("[data-list-chat]").toggleClass("d-none");
			$("[data-start-chat]").toggleClass("d-none");
		});

		$("[data-list-chat-list]").scroll(function() {
			if (Math.ceil($(this).scrollTop() + $(this).innerHeight()) >= $(this)[0].scrollHeight) {
				listPage += 1;
				loadChatHistory(listChatSearch);
			}
		});

		$("[data-start-chat-list]").scroll(function() {
			if (Math.ceil($(this).scrollTop() + $(this).innerHeight()) >= $(this)[0].scrollHeight) {
				newPage += 1;
				loadNewChat(newChatSearch);
			}
		});
	})

	window.addEventListener("focus", function() {
		if (selectedRoomId == null) return;
		loadChatRoom(false, false);
		loadInterval = setInterval(() => {
			loadChatRoom(false, false)
		}, 5000);
	})

	window.addEventListener("blur", function() {
		clearInterval(loadInterval);
	})
</script>