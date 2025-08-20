-- AlterTable
ALTER TABLE "clubs" ADD COLUMN     "classhelp_enabled" BOOLEAN NOT NULL DEFAULT false,
ADD COLUMN     "clubspace_enabled" BOOLEAN NOT NULL DEFAULT false,
ADD COLUMN     "logo_url" TEXT,
ADD COLUMN     "sat_math_minimum" INTEGER NOT NULL DEFAULT 750,
ADD COLUMN     "sat_randg_minimum" INTEGER NOT NULL DEFAULT 740,
ADD COLUMN     "sep_sat_enabled" BOOLEAN NOT NULL DEFAULT false,
ADD COLUMN     "sep_subject_enabled" BOOLEAN NOT NULL DEFAULT false,
ADD COLUMN     "session_length_sat" INTEGER NOT NULL DEFAULT 40,
ADD COLUMN     "session_length_subject" INTEGER NOT NULL DEFAULT 40,
ADD COLUMN     "time_multiplier" DOUBLE PRECISION NOT NULL DEFAULT 1.4,
ADD COLUMN     "whitelist_enabled" BOOLEAN NOT NULL DEFAULT false;

-- CreateTable
CREATE TABLE "hours_redemption" (
    "id" SERIAL NOT NULL,
    "user_id" INTEGER NOT NULL,
    "admin_id" INTEGER NOT NULL,
    "hours_redeemed" DOUBLE PRECISION NOT NULL,
    "redeemed_at" TIMESTAMP(3) NOT NULL,

    CONSTRAINT "hours_redemption_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "club_whitelist" (
    "id" SERIAL NOT NULL,
    "club_id" INTEGER NOT NULL,
    "user_id" INTEGER NOT NULL,
    "created_at" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT "club_whitelist_pkey" PRIMARY KEY ("id")
);

-- CreateTable
CREATE TABLE "club_whitelist_settings" (
    "club_id" INTEGER NOT NULL,
    "whitelist_sat" BOOLEAN NOT NULL DEFAULT false,
    "whitelist_act" BOOLEAN NOT NULL DEFAULT false,
    "whitelist_subject" BOOLEAN NOT NULL DEFAULT false,
    "whitelist_classhelp" BOOLEAN NOT NULL DEFAULT false,

    CONSTRAINT "club_whitelist_settings_pkey" PRIMARY KEY ("club_id")
);

-- CreateTable
CREATE TABLE "club_subjects" (
    "id" SERIAL NOT NULL,
    "club_id" INTEGER NOT NULL,
    "subject_name" VARCHAR(100) NOT NULL,
    "description" TEXT,
    "active" BOOLEAN NOT NULL DEFAULT true,
    "created_at" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP(3) NOT NULL,

    CONSTRAINT "club_subjects_pkey" PRIMARY KEY ("id")
);

-- CreateIndex
CREATE INDEX "hours_redemption_user_id_idx" ON "hours_redemption"("user_id");

-- CreateIndex
CREATE INDEX "hours_redemption_redeemed_at_idx" ON "hours_redemption"("redeemed_at");

-- CreateIndex
CREATE INDEX "club_whitelist_club_id_idx" ON "club_whitelist"("club_id");

-- CreateIndex
CREATE UNIQUE INDEX "club_whitelist_club_id_user_id_key" ON "club_whitelist"("club_id", "user_id");

-- CreateIndex
CREATE INDEX "club_subjects_club_id_active_idx" ON "club_subjects"("club_id", "active");

-- AddForeignKey
ALTER TABLE "hours_redemption" ADD CONSTRAINT "hours_redemption_user_id_fkey" FOREIGN KEY ("user_id") REFERENCES "users"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "hours_redemption" ADD CONSTRAINT "hours_redemption_admin_id_fkey" FOREIGN KEY ("admin_id") REFERENCES "users"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "club_whitelist" ADD CONSTRAINT "club_whitelist_club_id_fkey" FOREIGN KEY ("club_id") REFERENCES "clubs"("club_id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "club_whitelist" ADD CONSTRAINT "club_whitelist_user_id_fkey" FOREIGN KEY ("user_id") REFERENCES "users"("id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "club_whitelist_settings" ADD CONSTRAINT "club_whitelist_settings_club_id_fkey" FOREIGN KEY ("club_id") REFERENCES "clubs"("club_id") ON DELETE RESTRICT ON UPDATE CASCADE;

-- AddForeignKey
ALTER TABLE "club_subjects" ADD CONSTRAINT "club_subjects_club_id_fkey" FOREIGN KEY ("club_id") REFERENCES "clubs"("club_id") ON DELETE RESTRICT ON UPDATE CASCADE;